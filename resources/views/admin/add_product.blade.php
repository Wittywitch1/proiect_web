<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Produs</title>
    @vite(['resources/css/store.css'])
</head>
<body style="padding: 20px;">
<h2>Adaugă Produs Nou</h2>
<form method="POST" action="{{ route('admin.products.add') }}">
    @csrf
    <label>Nume:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Categorie:</label><br>
    <select name="category" required>
        <option value="femei">Femei</option>
        <option value="barbati">Bărbați</option>
        <option value="accesorii">Accesorii</option>
        <option value="incaltaminte">Încălțăminte</option>
    </select><br><br>

    <label>Preț (RON):</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Cantitate:</label><br>
    <input type="number" name="quantity" required><br><br>

    <label>URL Imagine:</label><br>
    <input type="text" name="image_url" required><br><br>

    <button type="submit">Salvează</button>
</form>
<br>
<a href="{{ route('admin.home') }}">Înapoi</a>
</body>
</html>
