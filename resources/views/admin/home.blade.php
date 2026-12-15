<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Panou Admin</title>
    @vite(['resources/css/store.css'])
</head>
<body style="padding: 20px;">
<h1>Bine ai venit, {{ Auth::guard('admin')->user()->name }}!</h1>

<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.products.add') }}">+ Adaugă produs nou</a> |
    <form method="POST" action="{{ route('admin.logout') }}" style="display:inline;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>

@if (session('success')) <p style="color: green;">{{ session('success') }}</p> @endif

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Imagine</th>
        <th>Nume</th>
        <th>Categorie</th>
        <th>Preț</th>
        <th>Stoc</th>
        <th>Acțiuni</th>
    </tr>
    @foreach ($products as $prod)
        <tr>
            <td>{{ $prod->id }}</td>
            <td><img src="{{ $prod->image_url }}" width="50" alt=""></td>
            <td>{{ $prod->name }}</td>
            <td>{{ $prod->category }}</td>
            <td>{{ $prod->price }} RON</td>
            <td>{{ $prod->quantity }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $prod->id) }}">Editează</a> |
                <a href="{{ route('admin.products.delete', $prod->id) }}" onclick="return confirm('Sigur ștergi produsul?');">Șterge</a>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
