<?php
//Larisa

namespace App\Http\Controllers;

use App\Models\Product;

/*
 * ProductController replaces pagina_principala.php and Category.php from the old PHP site.
 * In the old site each page opened its own PDO connection (require 'Conectare.php') and wrote
 * SQL by hand. In Laravel the connection is configured once in .env / config/database.php,
 * and the Product model (Eloquent) builds the queries for us, so Conectare.php is no longer needed.
 *
 * - home():     old pagina_principala.php. Loads the list of distinct categories
 *               (Product::categories() = "SELECT DISTINCT category FROM products") and sends
 *               it to resources/views/home.blade.php, which draws one card per category.
 * - category(): old Category.php. The category now comes from the URL (/categorie/{category})
 *               instead of $_GET['category']. It loads the products from that category
 *               ("SELECT * FROM products WHERE category = ?") plus the category list again
 *               for the "Vedeți și alte categorii" section, and renders category.blade.php.
 *               Laravel uses prepared statements automatically, like the old $pdo->prepare().
 */
class ProductController extends Controller
{
    public function home()
    {
        return view('home', [
            'categories' => Product::categories(),
        ]);
    }

    public function category(string $category)
    {
        return view('category', [
            'category'   => $category,
            'products'   => Product::where('category', $category)->orderBy('name')->get(),
            'categories' => Product::categories(),
        ]);
    }
}
