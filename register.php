<?php
session_start();
require_once 'DBController.php';

$errors = [];
$name = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (strlen($name) < 3 || strlen($name) > 150) {
        $errors["name"] = "Numele trebuie sa aiba intre 3 si 150 de caractere.";
    }

    if (strlen($email) > 100) {
        $errors["email"] = "Adresa de email nu poate depasi 100 de caractere.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Introduceti o adresa de email valida (exemplu: nume@gmail.com).";
    }

    if (strlen($password) < 8) {
        $errors["password"] = "Parola trebuie sa aiba minimum 8 caractere.";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $errors["password"] = "Parola trebuie sa contina cel putin o litera mare.";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $errors["password"] = "Parola trebuie sa contina cel putin o cifra.";
    } elseif (!preg_match("/[^a-zA-Z0-9]/", $password)) {
        $errors["password"] = "Parola trebuie sa contina cel putin un caracter special.";
    }

    if ($password != $confirm_password) {
        $errors["confirm_password"] = "Parolele introduse nu coincid.";
    }

    if (empty($errors)) {
        $db = new DBController();
        $result = $db->getDBResult("SELECT id FROM users WHERE email = ?", [$email]);

        if (!empty($result)) {
            $errors["email"] = "Aceasta adresa de email este deja folosita.";
        } else {
            $password = password_hash($password, PASSWORD_DEFAULT); // Criptam parola
            $query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";

            try {
                $db->updateDB($query, [$name, $email, $password]);
                header("Location: login.php");
                exit;
            } catch (Exception $e) {
                echo "Eroare la inregistrare.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Creare cont magazin</title>
</head>
<body>
<?php include "navbar.php"; ?>

    <h1>Creare cont magazin</h1>

    <form method="post">
        <div>
            <label for="name">Nume:</label><br>
            <input type="text" name="name" id="name" maxlength="150" value="<?php echo htmlspecialchars($name); ?>" required>
            <p id="nameError"><?php echo $errors["name"] ?? ""; ?></p>
        </div>

        <div>
            <label for="email">Email:</label><br>
            <input type="email" name="email" id="email" maxlength="100" value="<?php echo htmlspecialchars($email); ?>" required>
            <p id="emailError"><?php echo $errors["email"] ?? ""; ?></p>
        </div>

        <div>
            <label for="password">Parola:</label><br>
            <input type="password" name="password" id="password" required>
            <p id="passwordHint" hidden>Parola trebuie sa contina minimum 8 caractere, o litera mare, o cifra si un caracter special.</p>
            <p id="passwordError"><?php echo $errors["password"] ?? ""; ?></p>
        </div>

        <div>
            <label for="confirm_password">Confirma parola:</label><br>
            <input type="password" name="confirm_password" id="confirm_password" required>
            <p id="confirmError"><?php echo $errors["confirm_password"] ?? ""; ?></p>
        </div>

        <button type="submit">Creare cont</button>
    </form>

    <script>
        const nameInput = document.getElementById("name");
        const emailInput = document.getElementById("email");
        const passwordInput = document.getElementById("password");
        const confirmInput = document.getElementById("confirm_password");

        nameInput.addEventListener("input", function() {
            const len = this.value.trim().length;
            if (len < 3 || len > 150) {
                document.getElementById("nameError").textContent = "Numele trebuie sa aiba intre 3 si 150 de caractere.";
            } else {
                document.getElementById("nameError").textContent = "";
            }
        });

        emailInput.addEventListener("input", function() {
            const val = this.value;
            if (val.length > 100) {
                document.getElementById("emailError").textContent = "Adresa de email nu poate depasi 100 de caractere.";
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                document.getElementById("emailError").textContent = "Introduceti o adresa de email valida (exemplu: nume@gmail.com).";
            } else {
                document.getElementById("emailError").textContent = "";
            }
        });

        passwordInput.addEventListener("input", function() {
            const p = this.value;
            const isValid = p.length >= 8 && /[A-Z]/.test(p) && /[0-9]/.test(p) && /[^a-zA-Z0-9]/.test(p);

            document.getElementById("passwordHint").hidden = (p.length === 0 || isValid);
            document.getElementById("passwordError").textContent = "";

            if (confirmInput.value != "") {
                checkConfirmPassword();
            }
        });

        function checkConfirmPassword() {
            if (passwordInput.value != confirmInput.value) {
                document.getElementById("confirmError").textContent = "Parolele introduse nu coincid.";
            } else {
                document.getElementById("confirmError").textContent = "";
            }
        }

        confirmInput.addEventListener("input", checkConfirmPassword);
    </script>

</body>
</html>
