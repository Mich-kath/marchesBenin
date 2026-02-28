<?php
include "connexion.php";

if(!isset($_POST['marche_id'])) die("ID manquant !");
$id = intval($_POST['marche_id']);

$result = mysqli_query($connexion, "SELECT image FROM marche WHERE marche_id=$id");
$marche = mysqli_fetch_assoc($result);
$image_name = $marche['image'];

$nomMarche = mysqli_real_escape_string($connexion, $_POST['nomMarche']);
$description = mysqli_real_escape_string($connexion, $_POST['description']);
$capacite = intval($_POST['capacite']);
$adresse = mysqli_real_escape_string($connexion, $_POST['adresse']);
$telephone = mysqli_real_escape_string($connexion, $_POST['telephone']);
$Ville_id = intval($_POST['Ville_id']);

if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    if(!empty($image_name) && file_exists("image/".$image_name)) unlink("image/".$image_name);
    $image_name = time()."_".$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "image/".$image_name);
}

$sql = "UPDATE marche SET 
        nomMarche='$nomMarche',
        description='$description',
        capacite=$capacite,
        adresse='$adresse',
        telephone='$telephone',
        image='$image_name',
        Ville_id=$Ville_id
        WHERE marche_id=$id";

if(mysqli_query($connexion, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Erreur : ".mysqli_error($connexion);
}
?>