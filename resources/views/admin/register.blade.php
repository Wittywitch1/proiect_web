<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Înregistrare Admin</title>
    @vite(['resources/css/store.css'])
</head>
<body>
<div style="max-width: 400px; margin: 50px auto;">
    <h2>Creare cont Admin</h2>
    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('admin.register') }}">
        @csrf
        <label>Nume complet:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Parolă:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Înregistrare</button>
    </form>
    <p>Ai deja cont? <a href="{{ route('admin.login') }}">Autentifică-te</a></p>
</div>
</body>
</html>
