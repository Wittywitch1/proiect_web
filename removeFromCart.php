<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = $_SESSION['user_id'];
$cart_id = $_GET['cart_id'];

$db->updateDB("DELETE FROM tbl_cart WHERE id = ? AND user_id = ?", [$cart_id, $user_id]);

header("Location: cart.php");
exit;
?>