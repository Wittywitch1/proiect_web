
<?php
session_start();
require 'Conectare.php';

$category = trim($_GET['category'] ?? '');

$products = [];
$categories = [];
$error = '';

try {
    if ($category !== '') {
        $statement = $pdo->prepare(
            "SELECT * FROM products WHERE category = ?"
        );
        $statement->execute([$category]);
        $products = $statement->fetchAll(PDO::FETCH_OBJ);
    }

    $statement = $pdo->query(
        "SELECT DISTINCT category FROM products ORDER BY category"
    );
    $categories = $statement->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    $error = "Produsele nu au putut fi încărcate momentan.";
}

$pageTitle = $category !== ''
    ? ucfirst($category)
    : 'Toate produsele';
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> | Node.js Team Store</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="category-page">

    <section class="category-heading">
        <p class="category-eyebrow">NODE.JS TEAM STORE</p>

        <h1><?php echo htmlspecialchars($pageTitle); ?></h1>

        <p class="category-description">
            Descoperă piesele selectate din colecția noastră.
        </p>

        <div class="category-line"></div>
    </section>

    <?php if ($error !== ''): ?>

        <p class="category-message">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php elseif (count($products) === 0): ?>

        <section class="empty-products">
            <h2>Momentan nu avem produse disponibile.</h2>
            <p>Revino în curând pentru a descoperi noutățile noastre.</p>
            <a href="pagina_principala.php">Înapoi la pagina principală</a>
        </section>

    <?php else: ?>

        <div class="category-products">

            <?php foreach ($products as $product): ?>

                <article class="product-card">

                    <div class="product-image">
                        <?php if (!empty($product->image_url)): ?>
                            <img
                                src="<?php echo htmlspecialchars($product->image_url); ?>"
                                alt="<?php echo htmlspecialchars($product->name); ?>"
                            >
                        <?php else: ?>
                            <div class="no-product-image">
                                Imagine indisponibilă
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="product-info">

                        <h2>
                            <?php echo htmlspecialchars($product->name); ?>
                        </h2>

                        <p class="product-price">
                            <?php echo htmlspecialchars((string)$product->price); ?> lei
                        </p>

                        <p class="product-quantity">
                            <?php echo (int)$product->quantity; ?> bucăți disponibile
                        </p>

                        <?php if ((int)$product->quantity > 0): ?>

                            <form action="addToCart.php" method="post">
                                <button
                                    type="submit"
                                    name="product_id"
                                    value="<?php echo (int)$product->id; ?>"
                                    class="add-cart-button"
                                >
                                    Adaugă în coș
                                </button>
                            </form>

                        <?php else: ?>

                            <button class="add-cart-button unavailable" disabled>
                                Stoc epuizat
                            </button>

                        <?php endif; ?>

                    </div>
                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

    <section class="category-discover">

        <p class="discover-eyebrow">DESCOPERĂ MAI MULT</p>

        <h2>Stilul tău, următoarea ta alegere.</h2>

        <p>
            Explorează toate colecțiile și găsește produsele
            care ți se potrivesc.
        </p>

        <a href="pagina_principala.php#categorii">
            EXPLOREAZĂ COLECȚIILE
        </a>

    </section>

</main>

</body>
</html>
