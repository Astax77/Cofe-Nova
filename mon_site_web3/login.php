<?php
include "db.php";

$message = ""; // To store feedback messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row["password"])) {
            $message = "<span class='success'>Connexion réussie ! Bienvenue " . $row["username"] . "</span>
            <br><a href='payment.php' class='dashboard-link'>Accéder au paiement</a>";
        } else {
            $message = "<span class='error'>Mot de passe incorrect !</span>";
        }
    } else {
        $message = "<span class='error'>Nom d'utilisateur introuvable !</span>";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">

       <h2>Login first</h2>
        <?php if(!empty($message)) { echo "<div class='message'>$message</div>"; } ?>

        <form action="" method="POST">
            <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>

        <p class="switch-link">Pas de compte ? <a href="register.php">S’inscrire</a></p>
    </div>
</body>
</html>
