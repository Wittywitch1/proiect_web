<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    @vite(['resources/css/store.css'])
</head>
<body>
<div style="max-width: 400px; margin: 50px auto;">
    <h2>Autentificare Admin</h2>
    @if (session('success')) <p style="color: green;">{{ session('success') }}</p> @endif
    @if ($errors->any()) <p style="color: red;">{{ $errors->first() }}</p> @endif

    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Parolă:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
    <p>Nu ai cont? <a href="{{ route('admin.register') }}">Creează cont</a></p>
</div>
</body>
</html>
