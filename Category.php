<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
.grid {
    display: flex;
    overflow-x: auto;
    gap: 20px;
}

.card {
    flex: 0 0 250px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
}

.grid-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    width: 300px;
}

.category {
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.card > :nth-child(3) {grid-column: span 3;}
.card > :nth-child(4) {grid-column: span 3;}
.card > *  {grid-column: span 6;}

/* Category tiles */
.barbati      { background: linear-gradient(135deg, #2cf321, #fff); }
.femei        { background: linear-gradient(135deg, #ff16cc, #fff); }
.accesorii    { background: linear-gradient(135deg, #fbff28, #fff); }
.incaltaminte { background: linear-gradient(135deg, #7af6ff, #fff); }

/* Product cards (softer) */
.soft-barbati      { background: linear-gradient(135deg, #8ffc89, #fff); }
.soft-femei        { background: linear-gradient(135deg, #f180d8, #fff); }
.soft-accesorii    { background: linear-gradient(135deg, #f7f97e, #fff); }
.soft-incaltaminte { background: linear-gradient(135deg, #90ecf3, #fff); }

</style>


</head>
<body>
    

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
        //    echo "<form action='add_to_cart.php' method='post'>
      //  <button name='product_id' value='" . $row->id . "'>Add to cart</button>
     // </form>";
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