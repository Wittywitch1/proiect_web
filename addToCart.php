<?php
session_start();
require_once 'DBController.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$product_id = $_POST['product_id'];
$user_id = $_SESSION['user_id'];


$exista = $db->getDBResult("SELECT id FROM tbl_cart WHERE user_id = ? AND product_id = ?", [$user_id, $product_id]);

if ($exista) {
    
    $db->updateDB("UPDATE tbl_cart SET quantity = quantity + 1 WHERE id = ?", [$exista[0]['id']]);
} else {
   
    $db->updateDB("INSERT INTO tbl_cart (user_id, product_id, quantity) VALUES (?, ?, 1)", [$user_id, $product_id]);
}

header("Location: cart.php");
exit;
?>