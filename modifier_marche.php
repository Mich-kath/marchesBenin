<?php
include "connexion.php";
include "menu.php";

if(!isset($_GET['id'])) die("ID manquant !");
$id = intval($_GET['id']);

$result = mysqli_query($connexion, "SELECT * FROM marche WHERE marche_id = $id");
$marche = mysqli_fetch_assoc($result);
if(!$marche) die("Marché introuvable !");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier un marché</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h3>Modifier le marché</h3>

  <form method="POST" enctype="multipart/form-data" action="tr_modifier_marche.php">
    <input type="hidden" name="marche_id" value="<?php echo $marche['marche_id']; ?>">
    <input class="form-control mb-2" type="text" name="nomMarche" value="<?php echo htmlspecialchars($marche['nomMarche']); ?>" required>
    <textarea class="form-control mb-2" name="description" required><?php echo htmlspecialchars($marche['description']); ?></textarea>
    <input class="form-control mb-2" type="number" name="capacite" value="<?php echo $marche['capacite']; ?>" required>
    <input class="form-control mb-2" type="text" name="adresse" value="<?php echo htmlspecialchars($marche['adresse']); ?>" required>
    <input class="form-control mb-2" type="text" name="telephone" value="<?php echo htmlspecialchars($marche['telephone']); ?>" required>
    <input class="form-control mb-2" type="number" name="Ville_id" value="<?php echo $marche['Ville_id']; ?>" required>
    <p>Image actuelle : <?php echo $marche['image']; ?></p>
    <input class="form-control mb-2" type="file" name="image" accept="image/*">
    <button class="btn btn-warning" type="submit">Modifier</button>
    <a href="index.php" class="btn btn-secondary">Annuler</a>
  </form>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>