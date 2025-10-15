<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>خوش آمدید</title>
</head>
<body>
<h1>خوش آمدید، {{ $name }}!</h1>

<button id="logoutBtn">خروج</button>

<script>
    const logoutBtn = document.getElementById('logoutBtn');

    logoutBtn.addEventListener('click', async () => {
        const accessToken = localStorage.getItem('access_token'); // یا از cookie بخوان

        if (!accessToken) {
            alert('توکن پیدا نشد');
            return;
        }

        try {
            const response = await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${accessToken}`,
                    'Content-Type': 'application/json'
                }
            });

            const result = await response.json();
            console.log(result);

            // پاک کردن توکن ها
            localStorage.removeItem('access_token');
            localStorage.removeItem('refresh_token');

            // هدایت به صفحه login
            window.location.href = '/login';
        } catch (error) {
            console.error('خطا در خروج:', error);
        }
    });
</script>
</body>
</html>
