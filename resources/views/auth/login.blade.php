<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>User Login</h2>

    <form id="login-form" onsubmit="handleLogin(event)">
        <p>
            <label>Email Address:</label><br>
            <input type="email" id="email" required>
        </p>
        <p>
            <label>Password:</label><br>
            <input type="password" id="password" required>
        </p>
        <p>
            <button type="submit">Log In</button>
        </p>
    </form>

    <p>Don't have an account? <a href="/register">Register here</a></p>

    <script>
        async function handleLogin(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const res = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });

            const data = await res.json();

            if (res.ok) {
                localStorage.setItem('token', data.token);
                alert('Logged in successfully!');
                window.location.href = '/dashboard';
            } else {
                alert('Login failed: ' + (data.message || 'Invalid credentials'));
            }
        }
    </script>

</body>
</html>