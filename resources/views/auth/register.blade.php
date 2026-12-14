<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Creare cont - Node.js Team Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <h1>Creare cont magazin</h1>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div>
            <label for="name">Nume:</label>
            <input
                type="text"
                name="name"
                id="name"
                maxlength="150"
                value="{{ old('name') }}"
                required
            >
            <p id="nameError">{{ $errors->first('name') }}</p>
        </div>

        <div>
            <label for="email">Email:</label>
            <input
                type="email"
                name="email"
                id="email"
                maxlength="100"
                value="{{ old('email') }}"
                required
            >
            <p id="emailError">{{ $errors->first('email') }}</p>
        </div>

        <div>
            <label for="password">Parola:</label>
            <input
                type="password"
                name="password"
                id="password"
                required
            >
            <p id="passwordHint" hidden>
                Parola trebuie sa contina minimum 8 caractere, o litera mare, o cifra si un caracter special.
            </p>
            <p id="passwordError">{{ $errors->first('password') }}</p>
        </div>

        <div>
            <label for="password_confirmation">Confirma parola:</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                required
            >
            <p id="confirmError">{{ $errors->first('password') && $errors->first('password') === 'Parolele introduse nu coincid.' ? $errors->first('password') : '' }}</p>
        </div>

        <button type="submit">CREARE CONT</button>
    </form>

    <br>

    <a href="{{ route('login') }}">Ai deja cont? Autentifică-te</a>

    <script>
        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const confirmInput = document.getElementById("password_confirmation");

        nameInput.addEventListener("input", function () {
            const len = this.value.trim().length;

            document.getElementById("nameError").textContent =
                (len < 3 || len > 150)
                    ? "Numele trebuie sa aiba intre 3 si 150 de caractere."
                    : "";
        });

        emailInput.addEventListener("input", function () {
            const val = this.value;

            if (val.length > 100) {
                document.getElementById("emailError").textContent =
                    "Adresa de email nu poate depasi 100 de caractere.";
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                document.getElementById("emailError").textContent =
                    "Introduceti o adresa de email valida (exemplu: nume@gmail.com).";
            } else {
                document.getElementById("emailError").textContent = "";
            }
        });

        passwordInput.addEventListener("input", function () {
            const p = this.value;

            const isValid =
                p.length >= 8 &&
                /[A-Z]/.test(p) &&
                /[0-9]/.test(p) &&
                /[^a-zA-Z0-9]/.test(p);

            document.getElementById("passwordHint").hidden =
                (p.length === 0 || isValid);

            document.getElementById("passwordError").textContent = "";

            if (confirmInput.value !== "") {
                checkConfirmPassword();
            }
        });

        function checkConfirmPassword() {
            document.getElementById("confirmError").textContent =
                passwordInput.value !== confirmInput.value
                    ? "Parolele introduse nu coincid."
                    : "";
        }

        confirmInput.addEventListener("input", checkConfirmPassword);
    </script>

</body>
</html>
