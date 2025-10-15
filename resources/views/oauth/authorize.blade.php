<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>درخواست دسترسی</title>
</head>
<body>
<h2>{{ $client->name }} در حال درخواست دسترسی است</h2>

<p>این برنامه می‌خواهد به حساب شما دسترسی پیدا کند.</p>

<form method="post" action="/oauth/authorize">
    @csrf
    <input type="hidden" name="state" value="{{ $request->state }}">
    <input type="hidden" name="client_id" value="{{ $client->id }}">
    <input type="hidden" name="auth_token" value="{{ $authToken }}">
    <button type="submit">اجازه می‌دهم ✅</button>
</form>

<form method="post" action="/oauth/authorize?_method=DELETE">
    @csrf
    <input type="hidden" name="state" value="{{ $request->state }}">
    <input type="hidden" name="client_id" value="{{ $client->id }}">
    <input type="hidden" name="auth_token" value="{{ $authToken }}">
    <button type="submit">رد می‌کنم ❌</button>
</form>
</body>
</html>
