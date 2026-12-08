<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image_url = $_POST['image_url'];

    $db = new DBController();
    $query = "INSERT INTO products (name, category, price, quantity, image_url) VALUES (?, ?, ?, ?, ?)";

    try {
        $db->updateDB($query, [$name, $category, $price, $quantity, $image_url]);
        header("Location: admin_home.php");
        exit;
    } catch (Exception $e) {
        echo "Eroare: " . $e->getMessage();
    }
}
?>

<?php include "navbar.php"; ?>
<h2>Adaugă Produs</h2>
<form method="post">
    Nume: <input type="text" name="name" required><br>
    Categorie:
    <select name="category" required>
        <option value="femei">Femei</option>
        <option value="barbati">Bărbați</option>
        <option value="accesorii">Accesorii</option>
        <option value="incaltaminte">Încălțăminte</option>
    </select><br>
    Preț: <input type="number" step="0.01" name="price" required><br>
    Cantitate: <input type="number" name="quantity" required><br>
    URL Imagine: <input type="text" name="image_url" required><br>
    <button type="submit">Salvează</button>
</form>
<br>
<a href="admin_home.php">Înapoi la Home</a>