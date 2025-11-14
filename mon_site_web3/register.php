<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    // Check if username already exists
    $check = "SELECT * FROM users WHERE username='$user'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        echo "<p style='color:red'>Nom d'utilisateur déjà utilisé !</p>";
    } else {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES ('$user', '$hashed')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green'>Inscription réussie ! <a href='login.php'>Connectez-vous</a></p>";
        } else {
            echo "<p style='color:red'>Erreur : " . $conn->error . "</p>";
        }
    }
}
$conn->close();
?>

<form action="" method="POST">
    <input type="text" name="username" placeholder="Nom d'utilisateur" required><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br>
    <button type="submit">S’inscrire</button>
    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
</form>
 <link rel="stylesheet" href="signup.css">
