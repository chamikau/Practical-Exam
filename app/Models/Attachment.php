<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['mail_id', 'file_path', 'file_type', 'uploaded_at'];

    
    public function mails(): HasMany
    {
        return $table->hasOne(Mail::class);
    }

}
