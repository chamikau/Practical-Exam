<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

    <h2>Create Account</h2>
    
    <form id="register-form" onsubmit="handleRegister(event)">
        <p>
            <label>Name:</label><br>
            <input type="text" id="name" required>
        </p>
        <p>
            <label>Email Address:</label><br>
            <input type="email" id="email" required>
        </p>
        <p>
            <label>Password:</label><br>
            <input type="password" id="password" required placeholder="Minimum 8 characters">
        </p>
        <p>
            <label>Confirm Password:</label><br>
            <input type="password" id="password_confirmation" required>
        </p>
        <p>
            <button type="submit">Register</button>
        </p>
    </form>

    <p>Already have an account? <a href="/login">Login here</a></p>

    <script>
        async function handleRegister(e) {
            e.preventDefault();

            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password_confirmation').value;

            const res = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, email, password, password_confirmation })
            });

            const data = await res.json();

            if (res.ok) {
                localStorage.setItem('token', data.token);
                alert('Registration successful!');
                window.location.href = '/dashboard';
            } else {
                alert('Registration failed: ' + (data.message || 'Check inputs'));
            }
        }
    </script>

</body>
</html>