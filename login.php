<?php
session_start();
require_once 'DBController.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $db = new DBController();

    $query = "SELECT id, name, email, password FROM users WHERE email = ?";
    $user = $db->getDBResult($query, [$email]);

    if ($user && password_verify($password, $user[0]['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user[0]['id'];
        $_SESSION['user_name'] = $user[0]['name'];
        $_SESSION['user_email'] = $user[0]['email'];

        header("Location: pagina_principala.php");
        exit;

    } else {
        $message = "Email sau parola incorecta.";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <title>Autentificare</title>
</head>

<body>
<?php include "navbar.php"; ?>

    <h1>Autentificare</h1>

    <form method="post" autocomplete="off">

        <div style="margin-bottom: 15px;">
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="password">Parola:</label><br>
            <input type="password" name="password" id="password"
                   autocomplete="current-password" required>
        </div>

        <button type="submit">Autentificare</button>

        <?php if (!empty($message)) { ?>
            <p style="color: red;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

    </form>
    
    <br>
    <a href="register.php">Nu ai cont? Înregistrează-te aici</a>
</body>
</html>

