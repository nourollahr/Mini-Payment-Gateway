<!-- resources/views/vendor/passport/authorize.blade.php -->
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>اجازه دسترسی</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f0f0; }
        .authorize-form { background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; text-align: center; }
        button { padding: 0.5rem 1rem; margin: 0.5rem; border: none; border-radius: 4px; cursor: pointer; }
        .approve { background: #28a745; color: #fff; }
        .deny { background: #dc3545; color: #fff; }
    </style>
</head>
<body>
<div class="authorize-form">
    <h2>دسترسی به {{ $client->name }}</h2>
    <p>کاربر {{ $user->name }}، این اپلیکیشن درخواست دسترسی به داده‌های شما دارد.</p>

    <form method="POST" action="{{ route('passport.authorizations.approve') }}">
        @csrf
        @foreach ($request->all() as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
        <button type="submit" class="approve">اجازه می‌دهم</button>
    </form>

    <form method="POST" action="{{ route('passport.authorizations.deny') }}">
        @csrf
        @method('DELETE')
        @foreach ($request->all() as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
        <button type="submit" class="deny">ممنوع می‌کنم</button>
    </form>
</div>
</body>
</html>
