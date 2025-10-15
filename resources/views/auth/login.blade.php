<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f0f0; }
        .login-form { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { display: block; width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.5rem 1rem; background: #007BFF; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="login-form">
    <h2>ورود به سایت</h2>
    <form id="loginForm">
        <input type="email" name="username" placeholder="ایمیل" required>
        <input type="password" name="password" placeholder="رمز عبور" required>
        <input type="hidden" name="grant_type" value="password">
        <input type="hidden" name="client_id" value="{{ config('passport.website_client.id') }}">
        <input type="hidden" name="client_secret" value="{{ config('passport.website_client.secret') }}">
        <input type="hidden" name="scope" value="">
        <button type="submit">ورود</button>
    </form>
    <pre id="response"></pre>
</div>

<script>
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const loginResponse = await fetch('/api/oauth/token', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: new URLSearchParams(data)
            });

            const loginJson = await loginResponse.json();

            const accessToken = loginJson.access_token;
            const refresh_token = loginJson.refresh_token;

            if (!accessToken) {
                console.error('Login failed:', loginJson);
                return;
            }

            const meResponse = await fetch('/api/me', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${accessToken}`
                }
            });

            const meJson = await meResponse.json();
            localStorage.setItem('access_token', accessToken);
            localStorage.setItem('refresh_token', refresh_token);

            window.location.href = `/welcome?name=${encodeURIComponent(meJson.name)}`;

            console.log('User info:', meJson);
        } catch (error) {
            console.error(error);
            alert('خطا در ورود');
        }

        // document.getElementById('response').textContent = JSON.stringify(json, null, 2);
    });
</script>

</body>
</html>
