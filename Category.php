<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
<?php include "navbar.php"; ?>
    

<?php 
require 'Conectare.php';
$category = $_GET['category'] ?? '';

if (!empty($category)){

}
try {
    $statement = $pdo->prepare("SELECT * FROM products WHERE category  = ? ");
    $statement->execute([$category]);
    $rows = $statement->fetchAll(PDO::FETCH_OBJ);

    if(count($rows)===0){
        echo "No products in this category.";
    }
    else {
   
    echo "<h1> Produsele fac parte din categoria: $category </h1>";
    echo "<div class='grid'> ";
        foreach ($rows as $row){
            echo "<div class='card soft-$category'>";
            echo "<img width= '250' height='250' src=" . $row->image_url . ">";
            echo "<h3>" . $row->name . "</h3>";
            echo "<p>" . $row->price . " lei </p>";
            echo "<p>" . $row->quantity . " bucati </p>";
            
            //modifica aici 
            //
            //
            //
           echo "<form action='addToCart.php' method='post'>
       <button name='product_id' value='" . $row->id . "'>Add to cart</button>
     </form>";
      //
      //
      //
     //

            echo "<br>";
            echo "</div>";
        }

    echo "</div>";
    echo "<h2> Vedeti si alte categorii </h1>";
//reused 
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

    }
}
catch (PDOException $e){
    echo "Error: " . $e->getMessage();
}

?>
</body>
</html>