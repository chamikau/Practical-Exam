<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mail App</title>
</head>
<body>

    <div>
        <h2>Mail Application Dashboard</h2>
        <button onclick="showSection('inbox')">View Inbox</button> | 
        <button onclick="showSection('sent')">View Sent Items</button> | 
        <button onclick="showSection('compose')">Compose New Email</button> |
        <button onclick="logout()" style="background-color: #ff4d4d; color: white; border: none; padding: 5px 10px; cursor: pointer;">Logout</button>
    </div>
    
    <hr>

    <div id="sec-inbox" class="mail-sec">
        <h3>Inbox</h3>
        <label for="search-box">Search Sender:</label>
        <input type="text" id="search-box" onkeyup="searchInbox()" placeholder="Type names..."><br><br>
        
        <ul id="inbox-list"></ul>
    </div>

    <div id="sec-sent" class="mail-sec" style="display: none;">
        <h3>Sent Items</h3>
        <ul id="sent-list"></ul>
    </div>

    <div id="sec-compose" class="mail-sec" style="display: none;">
        <h3>Compose Email</h3>
        <form id="mail-form" onsubmit="sendMail(event)">
            <p>
                <label>To Email:</label><br>
                <input type="email" name="email" required>
            </p>
            <p>
                <label>Subject:</label><br>
                <input type="text" name="subject" required>
            </p>
            <p>
                <label>Message Body:</label><br>
                <textarea name="body" rows="6" cols="50" required></textarea>
            </p>
            <p>
                <label>Upload Attachments:</label><br>
                <input type="file" name="attachments[]" multiple>
            </p>
            <p>
                <button type="submit">Send Email</button>
            </p>
        </form>
    </div>

    <div id="sec-reader" class="mail-sec" style="display: none;">
        <button onclick="showSection('inbox')">&larr; Close and Go Back</button>
        <div id="mail-content"></div>
    </div>

    <script>
        const headers = {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'Accept': 'application/json'
        };

        async function logout() {
            try {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: headers
                });
            } catch (error) {
                console.log('Backend logout failed or route not found, clearing client side anyway.');
            }

            localStorage.removeItem('token');

            window.location.href = '/';
        }

        function showSection(id) {
            document.querySelectorAll('.mail-sec').forEach(el => el.style.display = 'none');
            document.getElementById(`sec-${id}`).style.display = 'block';
            
            if (id === 'inbox') loadInbox();
            if (id === 'sent') loadSent();
        }

        async function loadInbox() {
            if (!localStorage.getItem('token')) {
                window.location.href = '/login';
                return;
            }

            const res = await fetch('/api/inbox', { headers });
            
            if (res.status === 401) {
                logout();
                return;
            }

            const data = await res.json();
            const list = document.getElementById('inbox-list');
            
            list.innerHTML = data.map(m => `
                <li onclick="readMail(${m.id})" class="inbox-item" style="cursor: pointer; padding: 5px 0;">
                     <strong>From: ${m.sender.name}</strong> - Subject: ${m.subject}
                </li>
            `).join('');
        }

        async function loadSent() {
            const res = await fetch('/api/sent', { headers });
            const data = await res.json();
            const list = document.getElementById('sent-list');
            
            list.innerHTML = data.map(m => `
                <li>
                    <strong>To: ${m.receiver ? m.receiver.email : m.external_receiver}</strong> - Subject: ${m.subject}
                </li>
            `).join('');
        }

        async function readMail(id) {
            const res = await fetch(`/api/mail/${id}`, { headers });
            const m = await res.json();
            
            let filesHTML = '';
            if (m.attachments && m.attachments.length > 0) {
                filesHTML = '<br><p><strong>Files Linked:</strong></p>' + 
                    m.attachments.map(f => `<p><a href="/storage/${f.file_path}" target="_blank">Download File Resource</a></p>`).join('');
            }

            document.getElementById('mail-content').innerHTML = `
                <h3>Subject: ${m.subject}</h3>
                <p><strong>From:</strong> ${m.sender.name} (${m.sender.email})</p>
                <hr>
                <p style="white-space: pre-wrap;">${m.body}</p>
                ${filesHTML}
            `;
            showSection('reader');
        }

        async function sendMail(e) {
            e.preventDefault();
            const res = await fetch('/api/send', {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token')}` },
                body: new FormData(document.getElementById('mail-form'))
            });

            if (res.ok) {
                alert('Success: Email dispatched');
                document.getElementById('mail-form').reset();
                showSection('inbox');
            } else {
                alert('Error: Dispatch failed');
            }
        }

        function searchInbox() {
            const val = document.getElementById('search-box').value.toLowerCase();
            document.querySelectorAll('.inbox-item').forEach(item => {
                item.style.display = item.innerText.toLowerCase().includes(val) ? '' : 'none';
            });
        }

        document.addEventListener("DOMContentLoaded", loadInbox);
    </script>
</body>
</html>