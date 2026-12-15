<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Produs</title>
    @vite(['resources/css/store.css'])
</head>
<body style="padding: 20px;">
<h2>Adaugă Produs Nou</h2>
{{-- If AdminController::storeProduct() rejects the form (e.g. negative price), Laravel sends the
     admin back here with the messages in $errors; this block lists them so the admin sees why
     the product was not saved. old('field') refills each input with what was typed before. --}}
@if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
    </div>
@endif
<form method="POST" action="{{ route('admin.products.add') }}">
    @csrf
    <label>Nume:</label><br>
    <input type="text" name="name" value="{{ old('name') }}" maxlength="150" required><br><br>

    <label>Categorie:</label><br>
    <select name="category" required>
        <option value="femei">Femei</option>
        <option value="barbati">Bărbați</option>
        <option value="accesorii">Accesorii</option>
        <option value="incaltaminte">Încălțăminte</option>
    </select><br><br>

    <label>Preț (RON):</label><br>
    <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required><br><br>

    <label>Cantitate:</label><br>
    <input type="number" min="0" step="1" name="quantity" value="{{ old('quantity') }}" required><br><br>

    <label>URL Imagine:</label><br>
    <input type="text" name="image_url" value="{{ old('image_url') }}" maxlength="255" required><br><br>

    <button type="submit">Salvează</button>
</form>
<br>
<a href="{{ route('admin.home') }}">Înapoi</a>
</body>
</html>
