
<?php
session_start();
require_once 'DBController.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new DBController();
$user_id = $_SESSION['user_id'];

$cart_items = $db->getDBResult(
    "SELECT c.id, c.quantity, p.name, p.price
     FROM tbl_cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = ?",
    [$user_id]
);

$total = 0;
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coș de cumpărături</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<h1>Coș de cumpărături</h1>

<div class="cart-container">

    <?php if (count($cart_items) == 0) { ?>

        <p>Coșul este gol.</p>

    <?php } else { ?>

        <?php foreach ($cart_items as $item) {

            $subtotal = $item['price'] * $item['quantity'];
            $total = $total + $subtotal;
        ?>

            <div class="cart-item">

                <h3><?php echo htmlspecialchars($item['name']); ?></h3>

                <p>Preț: <?php echo $item['price']; ?> lei</p>

                <form method="post" action="updateCart.php">
                    <label>Cantitate:</label>

                    <input type="number" name="quantity"
                           value="<?php echo $item['quantity']; ?>" min="0">

                    <input type="hidden" name="cart_id"
                           value="<?php echo $item['id']; ?>">

                    <input type="submit" value="Actualizează">
                </form>

                <p>Subtotal: <?php echo $subtotal; ?> lei</p>

                <a href="removeFromCart.php?cart_id=<?php echo $item['id']; ?>">
                    Scoate produsul
                </a>

            </div>

        <?php } ?>

        <div class="cart-total">
            <h3>Total: <?php echo $total; ?> lei</h3>

            <a href="emptyCart.php">Golește coșul</a>
        </div>

    <?php } ?>

    <div class="cart-links">
        <a href="pagina_principala.php">Continuă cumpărăturile</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>
