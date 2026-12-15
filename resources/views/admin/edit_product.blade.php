<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Editează Produs</title>
    @vite(['resources/css/store.css'])
</head>
<body style="padding: 20px;">
<h2>Editează Produs: {{ $product->name }}</h2>
{{-- Same as on the add page: shows why AdminController::updateProduct() rejected the changes. --}}
@if ($errors->any())
    <div style="color: red;">
        @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
    </div>
@endif
<form method="POST" action="{{ route('admin.products.edit', $product->id) }}">
    @csrf~
    <label>Nume:</label><br>
    <input type="text" name="name" value="{{ $product->name }}" required><br><br>

    <label>Categorie:</label><br>
    <select name="category" required>
        <option value="femei" {{ $product->category == 'femei' ? 'selected' : '' }}>Femei</option>
        <option value="barbati" {{ $product->category == 'barbati' ? 'selected' : '' }}>Bărbați</option>
        <option value="accesorii" {{ $product->category == 'accesorii' ? 'selected' : '' }}>Accesorii</option>
        <option value="incaltaminte" {{ $product->category == 'incaltaminte' ? 'selected' : '' }}>Încălțăminte</option>
    </select><br><br>

    <label>Preț (RON):</label><br>
    <input type="number" step="0.01" min="0" name="price" value="{{ $product->price }}" required><br><br>

    <label>Cantitate:</label><br>
    <input type="number" min="0" step="1" name="quantity" value="{{ $product->quantity }}" required><br><br>

    <label>URL Imagine:</label><br>
    <input type="text" name="image_url" value="{{ $product->image_url }}" required><br><br>

    <button type="submit">Actualizează</button>
</form>
<br>
<a href="{{ route('admin.home') }}">Înapoi</a>
</body>
</html>
