<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$db = new DBController();
$products = $db->getDBResult("SELECT * FROM products ORDER BY id ASC");

include "navbar.php";
echo "Bine ai venit, " . htmlspecialchars($_SESSION['admin_name']) . "! <br><br>";
echo "<a href='admin_add_product.php'>Adaugă produs</a> | ";
echo "<a href='logout_admin.php'>Logout</a><br><br>";
?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Imagine</th>
        <th>Nume</th>
        <th>Categorie</th>
        <th>Pret</th>
        <th>Cantitate</th>
        <th>Actiuni</th>
    </tr>
    <?php foreach ($products as $prod): ?>
        <tr>
            <td><?= $prod['id'] ?></td>
            <td><img src="<?= htmlspecialchars($prod['image_url']) ?>" width="50"></td>
            <td><?= htmlspecialchars($prod['name']) ?></td>
            <td><?= htmlspecialchars($prod['category']) ?></td>
            <td><?= $prod['price'] ?> RON</td>
            <td><?= $prod['quantity'] ?></td>
            <td>
                <a href="admin_edit_product.php?id=<?= $prod['id'] ?>">Editează</a> |
                <a href="admin_delete_product.php?id=<?= $prod['id'] ?>" onclick="return confirm('Sigur ștergi produsul?');">Șterge</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>