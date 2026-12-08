<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: admin_home.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image_url = $_POST['image_url'];

    $query = "UPDATE products SET name = ?, category = ?, price = ?, quantity = ?, image_url = ? WHERE id = ?";

    try {
        $db->updateDB($query, [$name, $category, $price, $quantity, $image_url, $id]);
        header("Location: admin_home.php");
        exit;
    } catch (Exception $e) {
        echo "Eroare: " . $e->getMessage();
    }
}

$result = $db->getDBResult("SELECT * FROM products WHERE id = ?", [$id]);
if (!$result) {
    die("Produsul nu a fost găsit.");
}
$prod = $result[0];
?>

<?php include "navbar.php"; ?>
<h2>Editează Produs</h2>
<form method="post">
    Nume: <input type="text" name="name" value="<?= htmlspecialchars($prod['name']) ?>" required><br>
    Categorie:
    <select name="category" required>
        <option value="femei" <?= $prod['category'] == 'femei' ? 'selected' : '' ?>>Femei</option>
        <option value="barbati" <?= $prod['category'] == 'barbati' ? 'selected' : '' ?>>Bărbați</option>
        <option value="accesorii" <?= $prod['category'] == 'accesorii' ? 'selected' : '' ?>>Accesorii</option>
        <option value="incaltaminte" <?= $prod['category'] == 'incaltaminte' ? 'selected' : '' ?>>Încălțăminte</option>
    </select><br>
    Preț: <input type="number" step="0.01" name="price" value="<?= $prod['price'] ?>" required><br>
    Cantitate: <input type="number" name="quantity" value="<?= $prod['quantity'] ?>" required><br>
    URL Imagine: <input type="text" name="image_url" value="<?= htmlspecialchars($prod['image_url']) ?>" required><br>
    <button type="submit">Actualizează</button>
</form>
<br>
<a href="admin_home.php">Înapoi la Home</a>