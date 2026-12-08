<?php
// Numele fisierului curent, ex: "cart.php"
$pagina = basename($_SERVER['PHP_SELF']);
?>
<link rel="stylesheet" href="style.css">
<nav class="navbar">
    <a href="pagina_principala.php" class="brand">Node.js team store</a>

    <a href="pagina_principala.php" <?php if ($pagina == "pagina_principala.php") echo "class='activ'"; ?>>Acasă</a>
    <a href="cart.php" <?php if ($pagina == "cart.php") echo "class='activ'"; ?>>Coș</a>
    <a href="login.php" <?php if ($pagina == "login.php") echo "class='activ'"; ?>>Autentificare</a>
    <a href="register.php" <?php if ($pagina == "register.php") echo "class='activ'"; ?>>Înregistrare</a>

    <?php if (isset($_SESSION['user_id'])) { ?>
        <a href="logout.php">Deconectare</a>
    <?php } ?>

    <a href="admin_home.php" <?php if ($pagina == "admin_home.php") echo "class='activ'"; ?>>Admin</a>
</nav>
