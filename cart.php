<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = $_SESSION['user_id'];

$cart_items = $db->getDBResult("SELECT c.id, c.quantity, p.name, p.price FROM tbl_cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?", [$user_id]);

include "navbar.php";
echo "<h1>Coș de cumpărături</h1>";

$total = 0;

if (count($cart_items) == 0) {
    echo "<p>Coșul este gol.</p>";
} else {
    foreach ($cart_items as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $total = $total + $subtotal;

        echo "<div>" . htmlspecialchars($item['name']) . " - " . $item['price'] . " lei
            <form method='post' action='updateCart.php'>
                <input type='number' name='quantity' value='" . $item['quantity'] . "' min='0' />
                <input type='hidden' name='cart_id' value='" . $item['id'] . "' />
                <input type='submit' value='Actualizează' />
            </form>
            Subtotal: " . $subtotal . " lei
            <br>
            <br>
            <a href='removeFromCart.php?cart_id=" . $item['id'] . "'>Scoate</a>
        </div><br>";
    }

    echo "<h3>Total: " . $total . " lei</h3>";
    echo "<a href='emptyCart.php'>Golește coșul</a><br><br>";
}

echo "<a href='pagina_principala.php'>Continuă cumpărăturile</a><br><br>";
echo "<a href='logout.php'>Logout</a>";
?>