<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
 <title>Vizualizare Inregistrari</title>
 <meta charset="utf-8">

</head>
<body>
<?php include "navbar.php"; ?>
<h1>Inregistrarile din tabela products</h1>
<p><b>Toate inregistrarile din products</b></p>

<?php
require("Conectare.php");

try {
    $statement = $pdo->query("SELECT DISTINCT category FROM products");
    $rows = $statement->fetchAll(PDO::FETCH_OBJ);

    if (count($rows) > 0) {
        echo "<div class='grid-container'>";
        foreach ($rows as $row) {
            $cat = $row->category;
            echo "<div class='category $cat'> <a href='Category.php?category=" . htmlspecialchars($row->category) . "'>" . htmlspecialchars($row->category) . "</a></div>";
        }
    } else {
        echo "<p>Nu exista inregistrari in tabela.</p>";
    }
}
catch (PDOException $e) {
    echo "Eroare: " . htmlspecialchars($e->getMessage());
}


?>

</body>
</html>
