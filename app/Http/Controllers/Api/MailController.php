<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Models\Attachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail as Mailer;

class MailController extends Controller
{
    public function inbox(Request $request)
    {
        $mails = Mail::where('receiver_id', $request->user()->id)
            ->with(['sender', 'attachments'])
            ->latest()
            ->get();

        return response()->json($mails);
    }


    public function sent(Request $request)
    {
        $mails = Mail::where('sender_id', $request->user()->id)
            ->with(['receiver', 'attachments'])
            ->latest()
            ->get();

        return response()->json($mails);
    }

    

    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);

        $sender = $request->user();
        $targetEmail = $request->input('email');
        
        $cleanSubject = strip_tags($request->input('subject'));
        $cleanBody = strip_tags($request->input('body'));

        $receiver = User::where('email', $targetEmail)->first();

        $mailRecord = Mail::create([
            'sender_id' => $sender ? $sender->id : null,
            'receiver_id' => $receiver ? $receiver->id : null,
            'external_receiver' => !$receiver ? $targetEmail : null,
            'subject' => $cleanSubject,
            'body' => $cleanBody,
            'status' => 'unread'
        ]);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('mail_attachments', 'public'); 
                
                Attachment::create([
                    'mail_id' => $mailRecord->id,
                    'file_path' => $path,
                    'file_type' => $file->getMimeType()
                ]);
            }
        }

        if (!$receiver) {
            Mailer::raw($cleanBody, function ($message) use ($targetEmail, $cleanSubject) {
                $message->to($targetEmail)->subject($cleanSubject);
            });
        }

        return response()->json(['message' => 'Mail sent successfully!'], 201);
    }

    public function show(Request $request, $id)
    {
        $mail = Mail::with(['sender', 'receiver', 'attachments'])->findOrFail($id);

        if ($mail->sender_id !== $request->user()->id && $mail->receiver_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($mail->receiver_id === $request->user()->id && $mail->status === 'unread') {
            $mail->update(['status' => 'read']);
        }

        return response()->json($mail);
    }
}