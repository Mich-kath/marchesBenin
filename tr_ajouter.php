<?php
include "connexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 

    $nomMarche = mysqli_real_escape_string($connexion, $_POST['nomMarche']);
    $description = mysqli_real_escape_string($connexion, $_POST['description']);
    $capacite = intval($_POST['capacite']);
    $adresse = mysqli_real_escape_string($connexion, $_POST['adresse']);
    $telephone = mysqli_real_escape_string($connexion, $_POST['telephone']);
    $Ville_id = intval($_POST['Ville_id']);

    $image_name = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "image/".$image_name);
    }

    $sql = "INSERT INTO marche (nomMarche, description, capacite, adresse, telephone, image, Ville_id)
            VALUES ('$nomMarche','$description',$capacite,'$adresse','$telephone','$image_name',$Ville_id)";

    if (mysqli_query($connexion, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
?>