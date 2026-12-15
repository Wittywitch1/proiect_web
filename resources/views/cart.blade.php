<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coș de cumpărături | Node.js Team Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .cart-page { max-width: 900px; margin: 140px auto 60px; padding: 0 20px; }
        .cart-page h1 { margin-bottom: 30px; }
        .cart-item { display: flex; align-items: center; gap: 20px; padding: 16px 0; border-bottom: 1px solid #ddd; }
        .cart-item img { width: 80px; height: 100px; object-fit: cover; }
        .cart-item-info { flex: 1; }
        .cart-item form { display: flex; gap: 8px; align-items: center; }
        .cart-item input[type=number] { width: 60px; padding: 4px; }
        .cart-total { text-align: right; margin: 30px 0; }
        .cart-links { display: flex; justify-content: space-between; }
    </style>
</head>

<body>

    <header class="navbar">

        <a href="{{ route('home') }}" class="brand">
            NODE.JS TEAM STORE
        </a>

        <a href="{{ route('home') }}">ACASĂ</a>
        <a href="#">PRODUSE</a>
        <a href="{{ route('home') }}#categorii">CATEGORII</a>
        <a href="#">CONTACT</a>
        <a href="{{ route('cart.index') }}" class="active">COȘ</a>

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
        @endauth

    </header>

    <main class="cart-page">

        <h1>Coș de cumpărături</h1>

        @if (count($items) == 0)

            <p>Coșul este gol.</p>

        @else

            @foreach ($items as $item)
                <div class="cart-item">
                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">

                    <div class="cart-item-info">
                        <strong>{{ $item->product->name }}</strong><br>
                        {{ $item->product->price }} lei<br>
                        Subtotal: {{ $item->product->price * $item->quantity }} lei
                    </div>

                    <form method="POST" action="{{ route('cart.update', $item->id) }}">
                        @csrf
                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="0">
                        <button type="submit">Actualizează</button>
                    </form>

                    <a href="{{ route('cart.remove', $item->id) }}">Scoate</a>
                </div>
            @endforeach

            <h3 class="cart-total">Total: {{ $total }} lei</h3>

        @endif

        <div class="cart-links">
            <a href="{{ route('home') }}#categorii">Continuă cumpărăturile</a>

            @if (count($items) > 0)
                <a href="{{ route('cart.empty') }}">Golește coșul</a>
            @endif
        </div>

    </main>

</body>
</html>