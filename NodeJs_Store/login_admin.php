<?php
session_start();
require_once 'DBController.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = new DBController();
    $query = "SELECT id, name, password FROM admins WHERE username = ?";
    $admin = $db->getDBResult($query, [$username]);

    if ($admin && password_verify($password, $admin[0]['password'])) {
        $_SESSION['admin_id'] = $admin[0]['id'];
        $_SESSION['admin_name'] = $admin[0]['name'];
        header("Location: admin_home.php");
        exit;
    } else {
        echo "Invalid username or password";
    }
}
?>

<?php include "navbar.php"; ?>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
<p>Nu ai cont?<a href="register_admin.php">Register</a></p>