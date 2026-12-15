
<?php
session_start();
require "Conectare.php";

$categories = [];
$error = "";

try {
    $statement = $pdo->query(
        "SELECT DISTINCT category FROM products ORDER BY category"
    );

    $categories = $statement->fetchAll(PDO::FETCH_OBJ);

} catch (PDOException $e) {
    $error = "Categoriile nu pot fi încărcate momentan.";
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Node.js Team Store</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<main class="homepage">

    <!-- BANNER PRINCIPAL CU DOUA FOTOGRAFII -->

    <section class="home-hero">

        <div class="home-hero-photo home-hero-women">
            <span>WOMEN</span>
        </div>

        <div class="home-hero-photo home-hero-men">
            <span>MEN</span>
        </div>

        <div class="home-hero-overlay"></div>

        <div class="home-hero-content">

            <p class="home-eyebrow">NODE.JS TEAM STORE</p>

            <h1>Discover your<br>own style.</h1>

            <p>Elegance is a choice. Make yours.</p>

            <a href="#categorii" class="home-hero-button">
                DESCOPERĂ COLECȚIA
            </a>

        </div>

    </section>


    <!-- CATEGORIILE MAGAZINULUI -->

    <section class="home-categories" id="categorii">

        <div class="home-section-heading">

            <p class="home-eyebrow">COLECȚIILE NOASTRE</p>

            <h2>Explorează colecțiile</h2>

            <p>
                Alege categoria preferată și descoperă produsele noastre.
            </p>

        </div>

        <?php if ($error !== ""): ?>

            <p class="category-message">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php elseif (count($categories) > 0): ?>

            <div class="home-category-grid">

                <?php foreach ($categories as $row): ?>

                    <?php
                    $cat = $row->category;
                    $categoryClass = strtolower($cat);
                    ?>

                    <a
                        class="home-category-card <?php echo htmlspecialchars($categoryClass); ?>"
                        href="Category.php?category=<?php echo urlencode($cat); ?>"
                    >

                        <span>
                            <?php echo htmlspecialchars(ucfirst($cat)); ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>Momentan nu există categorii disponibile.</p>

        <?php endif; ?>

    </section>


    <!-- SECTIUNEA FINALA -->

    <section class="category-discover">

        <p class="discover-eyebrow">
            NODE.JS TEAM STORE
        </p>

        <h2>Stilul tău, următoarea ta alegere.</h2>

        <p>
            Descoperă colecțiile noastre și găsește produsele
            care ți se potrivesc.
        </p>

        <a href="#categorii">
            EXPLOREAZĂ COLECȚIILE
        </a>

    </section>

</main>

</body>
</html>
