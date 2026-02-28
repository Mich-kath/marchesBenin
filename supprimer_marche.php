<?php
include "connexion.php";

if(!isset($_GET['id'])) die("ID manquant !");
$id = intval($_GET['id']);

$result = mysqli_query($connexion, "SELECT image FROM marche WHERE marche_id=$id");
$marche = mysqli_fetch_assoc($result);
if($marche && !empty($marche['image']) && file_exists("image/".$marche['image'])) {
    unlink("image/".$marche['image']);
}

$sql = "DELETE FROM marche WHERE marche_id=$id";
if(mysqli_query($connexion, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Erreur : ".mysqli_error($connexion);
}
?>