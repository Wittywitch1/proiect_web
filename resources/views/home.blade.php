
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Node.js Team Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <header class="navbar">

        <a href="{{ route('home') }}" class="brand">
            NODE.JS TEAM STORE
        </a>

        <a href="{{ route('home') }}" class="active">ACASĂ</a>
        <a href="{{ route('category.show', 'femei') }}">PRODUSE</a>
        <a href="#categorii">CATEGORII</a>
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

    <main class="homepage">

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

        <section class="home-categories" id="categorii">

            <div class="home-section-heading">

                <p class="home-eyebrow">COLECȚIILE NOASTRE</p>

                <h2>Explorează colecțiile</h2>

                <p>
                    Alege categoria preferată și descoperă produsele noastre.
                </p>

            </div>

            <div class="home-category-grid">

                @foreach ($categories as $category)

                    <?php
                        $cat = $category->category;
                        $categoryClass = strtolower($cat);
                    ?>

                <a
                    class="home-category-card {{ $categoryClass }}"
                   href="{{ route('category.show', $cat) }}"
                >
                    <span>
                        {{ ucfirst($cat) }}
                    </span>
                </a>

                @endforeach

            </div>

        </section>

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
