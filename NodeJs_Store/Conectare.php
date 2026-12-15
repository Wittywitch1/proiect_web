<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$db = 'magazin2';

try {
    $pdo = new PDO("mysql:host=$hostname;dbname=$db;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
    die("Nu s-a putut conecta la baza de date: " . $e->getMessage());
}
