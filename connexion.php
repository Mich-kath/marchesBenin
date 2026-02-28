<?php
// Connexion à la base de données
$connexion = mysqli_connect("localhost", "root", "", "marchesbenin");

if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>