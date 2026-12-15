<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/*
 * AdminController handles every /admin/... route in routes/web.php and the views in resources/views/admin/.
 * It replaces the old register_admin.php, login_admin.php, logout_admin.php, admin_home.php,
 * admin_add_product.php, admin_edit_product.php and admin_delete_product.php.
 *
 * Admins log in through the separate "admin" guard (config/auth.php), so an admin session is kept
 * apart from a normal customer session: Auth::guard('admin') instead of $_SESSION['admin_id'].
 *
 * - showRegister()/register(): shows the form and creates an admin (name, username, email, password).
 *   validate() checks the form and sends the user back with errors if something is wrong;
 *   the password is hashed by the Admin model.
 * - showLogin()/login(): logs in by username + password (like the old login_admin.php).
 *   session()->regenerate() gives the browser a new session id after login, for security.
 * - logout(): logs the admin out and goes back to the admin login page.
 * - home(): the admin panel, a table of all products (old admin_home.php).
 * - showAddProduct()/storeProduct(), showEditProduct()/updateProduct(), deleteProduct():
 *   add, edit and delete products with the Product model instead of hand-written SQL.
 *   findOrFail() shows a 404 page if the product id does not exist.
 *
 * The admin routes have no middleware, so every panel/product action first calls
 * notLoggedIn(), which sends visitors who are not logged in as admin to the admin login page.
 */
class AdminController extends Controller
{
    private function notLoggedIn(): bool
    {
        return ! Auth::guard('admin')->check();
    }

    private function productRules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:150'],
            'category'  => ['required', 'in:femei,barbati,accesorii,incaltaminte'],
            'price'     => ['required', 'numeric', 'min:0'],
            'quantity'  => ['required', 'integer', 'min:0'],
            'image_url' => ['required', 'string', 'max:255'],
        ];
    }

    public function showRegister()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'unique:admins,username'],
            'email'    => ['required', 'email', 'max:100', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        Admin::create($validated);

        return redirect()->route('admin.login')
            ->with('success', 'Contul de admin a fost creat. Te poți autentifica.');
    }

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.home');
        }

        return back()->withErrors([
            'username' => 'Username sau parolă incorectă.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function home()
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        return view('admin.home', [
            'products' => Product::orderBy('id')->get(),
        ]);
    }

    public function showAddProduct()
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        return view('admin.add_product');
    }

    public function storeProduct(Request $request)
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        Product::create($request->validate($this->productRules()));

        return redirect()->route('admin.home')->with('success', 'Produsul a fost adăugat.');
    }

    public function showEditProduct($id)
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        return view('admin.edit_product', [
            'product' => Product::findOrFail($id),
        ]);
    }

    public function updateProduct(Request $request, $id)
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        Product::findOrFail($id)->update($request->validate($this->productRules()));

        return redirect()->route('admin.home')->with('success', 'Produsul a fost actualizat.');
    }

    public function deleteProduct($id)
    {
        if ($this->notLoggedIn()) {
            return redirect()->route('admin.login');
        }

        Product::findOrFail($id)->delete();

        return redirect()->route('admin.home')->with('success', 'Produsul a fost șters.');
    }
}
