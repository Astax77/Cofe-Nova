<?php
include "db.php";

$sql = "SELECT id, username FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Liste des utilisateurs inscrits :</h2>";
    echo "<ul>";
    while($row = $result->fetch_assoc()) {
        echo "<li>" . $row["id"] . " - " . $row["username"] . "</li>";
    }
    echo "</ul>";
} else {
    echo "Aucun utilisateur inscrit.";
}

$conn->close();
?>