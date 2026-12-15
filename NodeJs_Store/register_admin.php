<?php
session_start();
require_once 'DBController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Criptăm parola

    $db = new DBController();
    $query = "INSERT INTO admins (username, email, password, name) VALUES (?, ?, ?, ?)";

    try {
        $db->updateDB($query, [$username, $email, $password, $name]);
        echo "Înregistrare reușită! <a href='login_admin.php'>Conectează-te aici</a>";
    } catch (Exception $e) {
        echo "Eroare: " . $e->getMessage();
    }
}
?>

<?php include "navbar.php"; ?>
<form method="post">
    Nume complet: <input type="text" name="name" required><br>
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
<p>Ai deja cont?<a href="login_admin.php">Login</a></p>