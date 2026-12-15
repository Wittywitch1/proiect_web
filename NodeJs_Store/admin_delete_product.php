<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $db = new DBController();

    try {
        $db->updateDB("DELETE FROM products WHERE id = ?", [$id]);
    } catch (Exception $e) {
        echo "Eroare la ștergere: " . $e->getMessage();
        exit;
    }
}

header("Location: admin_home.php");
exit;