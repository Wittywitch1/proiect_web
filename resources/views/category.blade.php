{{-- Larisa --}}
{{--
    category.blade.php replaces the old Category.php.
    ProductController::category() sends three variables here:
      $category   - the category name taken from the URL (/categorie/{category}),
      $products   - the products in that category (old: SELECT * FROM products WHERE category = ?),
      $categories - every category, for the "Vedeți și alte categorii" section at the bottom.
    The <head> and navbar are the same as in home.blade.php (old: include "navbar.php"), and
    @vite loads app.css/store.css so the page has the same styling as the rest of the store.
    {{ }} escapes the values automatically (the old echo did not, so it allowed HTML injection).
    @foreach replaces the old foreach + echo, and @if ($products->isEmpty()) replaces count($rows) === 0.
    "Add to cart" posts product_id to route('cart.add') (old: addToCart.php); @csrf adds the
    security token Laravel requires on every POST form. Guests are sent to the login page,
    because the cart routes require an account.
--}}
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ ucfirst($category) }} | Node.js Team Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <header class="navbar">

        <a href="{{ route('home') }}" class="brand">
            NODE.JS TEAM STORE
        </a>

        <a href="{{ route('home') }}">ACASĂ</a>
        <a href="#">PRODUSE</a>
        <a href="{{ route('home') }}#categorii" class="active">CATEGORII</a>
        <a href="#">CONTACT</a>
        <a href="{{ route('cart.index') }}">COȘ</a>

        @auth
           <span class="navbar-user">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="22" height="22"
                     viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                     <circle cx="12" cy="8" r="4"/>
                     <path d="M5 21a7 7 0 0 1 14 0"/>
                </svg>

                <span class="user-tooltip">
                    {{ Auth::user()->name }}
                </span>
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">LOGOUT</button>
            </form>
        @else
            <a href="{{ route('login') }}">LOGIN</a>
            <a href="{{ route('register') }}">REGISTER</a>
        @endauth

    </header>

    <main class="category-page">

        <div class="category-heading">
            <p class="home-eyebrow">COLECȚIA</p>
            <h1>{{ ucfirst($category) }}</h1>
            <div class="category-line"></div>
        </div>

        @if ($products->isEmpty())
            <p class="empty-products">Nu există produse în această categorie.</p>
        @else
            <div class="category-products">
                @foreach ($products as $product)
                    <div class="product-card">
                        <div class="product-image">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        </div>

                        <div class="product-info">
                            <h2>{{ $product->name }}</h2>
                            <p class="product-price">{{ $product->price }} lei</p>
                            <p class="product-quantity">{{ $product->quantity }} bucăți</p>

                            @auth
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button class="add-cart-button">Adaugă în coș</button>
                                </form>
                            @else
                                <a class="add-cart-button" href="{{ route('login') }}">Autentifică-te pentru a cumpăra</a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <section class="home-categories">
            <div class="home-section-heading">
                <h2>Vedeți și alte categorii</h2>
            </div>

            <div class="home-category-grid">
                @foreach ($categories as $cat)
                    <a class="home-category-card {{ strtolower($cat->category) }}"
                       href="{{ route('category.show', $cat->category) }}">
                        <span>{{ ucfirst($cat->category) }}</span>
                    </a>
                @endforeach
            </div>
        </section>

    </main>

</body>
</html>
