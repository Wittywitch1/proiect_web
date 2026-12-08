
<!DOCTYPE html>
<html>
<head>
 <title>Vizualizare Inregistrari</title>
 <meta charset="utf-8">

 <style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }
    h1 {
        color: #333;
    }

    .grid-container {
        display: grid;
        grid-template-columns: auto auto;;
        gap: 10px;
        height: auto;
        width:200px;
        background-color: #f9f9f9;
    }
    .category {
        background-color: #cbfff8;
        border: 1px solid #ccc;
        padding: 10px;
        margin-bottom: 5px;
        border-radius: 5px;
        width: 50px;
        height:50px;

        /* Category tiles */
.barbati      { background: linear-gradient(135deg, #e8894a, #fff); }
.femei        { background: linear-gradient(135deg, #e49aa6, #fff); }
.accesorii    { background: linear-gradient(135deg, #e8c25a, #fff); }
.incaltaminte { background: linear-gradient(135deg, #a8775a, #fff); }

/* Product cards (softer) */
.soft-barbati      { background: linear-gradient(135deg, #f6c9a8, #fff); }
.soft-femei        { background: linear-gradient(135deg, #f4cfd5, #fff); }
.soft-accesorii    { background: linear-gradient(135deg, #f5e2a8, #fff); }
.soft-incaltaminte { background: linear-gradient(135deg, #d9bfae, #fff); }
    }

    </style> 
</head>
<body>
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
