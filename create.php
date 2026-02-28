<?php
include "menu.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajouter un marché</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style>
    :root {
      --bottle-green: #0B4F3A;
      --bottle-green-light: #1B6D4A;
      --bottle-green-soft: #E8F3E9;
      --bottle-green-pale: #D4E9D7;
      --gold-accent: #C6A43F;
    }
    
    body {
      background: linear-gradient(135deg, var(--bottle-green-soft) 0%, #ffffff 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .container {
      max-width: 600px;
    }
    
    .card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 20px 40px rgba(11, 79, 58, 0.15);
      background: white;
      backdrop-filter: blur(10px);
      overflow: hidden;
    }
    
    .card-header {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      color: white;
      padding: 25px 30px;
      border: none;
    }
    
    .card-header h3 {
      margin: 0;
      font-weight: 600;
      font-size: 1.8rem;
      letter-spacing: 0.5px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .card-header h3 i {
      margin-right: 10px;
      color: var(--gold-accent);
    }
    
    .card-body {
      padding: 30px;
    }
    
    .form-control, .form-select {
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      padding: 12px 15px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }
    
    .form-control:focus, .form-select:focus {
      border-color: var(--bottle-green);
      box-shadow: 0 0 0 0.2rem rgba(11, 79, 58, 0.25);
      background: white;
    }
    
    .form-control:hover, .form-select:hover {
      border-color: var(--bottle-green-light);
    }
    
    .form-label {
      color: var(--bottle-green);
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    .input-group-text {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      color: white;
      border: none;
      border-radius: 12px 0 0 12px;
    }
    
    .btn-success {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      border: none;
      padding: 12px 30px;
      border-radius: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(11, 79, 58, 0.3);
    }
    
    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(11, 79, 58, 0.4);
      background: linear-gradient(135deg, var(--bottle-green-light) 0%, var(--bottle-green) 100%);
    }
    
    .btn-secondary {
      background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
      border: none;
      padding: 12px 30px;
      border-radius: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      margin-left: 10px;
    }
    
    .btn-secondary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(108, 117, 125, 0.4);
    }
    
    .btn i {
      margin-right: 8px;
    }
    
    .file-upload-wrapper {
      position: relative;
      margin-bottom: 20px;
    }
    
    .file-upload-wrapper .form-control {
      padding: 10px 15px;
    }
    
    .file-upload-wrapper small {
      color: var(--bottle-green);
      margin-top: 5px;
      display: block;
      font-style: italic;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .separator {
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--bottle-green-pale), transparent);
      margin: 25px 0;
    }
    
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .card {
      animation: fadeIn 0.6s ease-out;
    }
    
    /* Style pour les icônes (si vous utilisez Font Awesome) */
    .fa-icon {
      color: var(--gold-accent);
      margin-right: 10px;
    }
  </style>
  <!-- Ajout de Font Awesome pour les icônes (optionnel) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="container mt-5">
  <div class="card">
    <div class="card-header text-center">
      <h3>
        <i class="fas fa-store-alt"></i>
        Ajouter un marché
      </h3>
      <p class="mb-0" style="opacity: 0.9; font-size: 0.9rem;">
        <i class="fas fa-leaf"></i> Nouveau marché local
      </p>
    </div>
    
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data" action="tr_ajouter.php">
        <!-- Nom du marché -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-tag"></i> Nom du marché
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-store"></i></span>
            <input class="form-control" type="text" name="nomMarche" placeholder="Ex: Marché central" required>
          </div>
        </div>
        
        <!-- Description -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-align-left"></i> Description
          </label>
          <textarea class="form-control" name="description" placeholder="Décrivez le marché..." rows="3" required></textarea>
        </div>
        
        <!-- Capacité -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-users"></i> Capacité
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user-friends"></i></span>
            <input class="form-control" type="number" name="capacite" placeholder="Nombre de places" required>
          </div>
        </div>
        
        <!-- Adresse -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-map-marker-alt"></i> Adresse
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-location-dot"></i></span>
            <input class="form-control" type="text" name="adresse" placeholder="Adresse complète" required>
          </div>
        </div>
        
        <!-- Téléphone -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-phone"></i> Téléphone
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-phone-alt"></i></span>
            <input class="form-control" type="text" name="telephone" placeholder="Numéro de contact" required>
          </div>
        </div>
        
        <!-- Ville ID -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-city"></i> Ville ID
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-building"></i></span>
            <input class="form-control" type="number" name="Ville_id" placeholder="ID de la ville" required>
          </div>
        </div>
        
        <div class="separator"></div>
        
        <!-- Image -->
        <div class="form-group">
          <label class="form-label">
            <i class="fas fa-image"></i> Image du marché
          </label>
          <div class="file-upload-wrapper">
            <input class="form-control" type="file" name="image" accept="image/*">
            <small>
              <i class="fas fa-info-circle"></i> 
              Formats acceptés : JPG, PNG, GIF (max 5 Mo)
            </small>
          </div>
        </div>
        
        <!-- Boutons -->
        <div class="text-center mt-4">
          <button class="btn btn-success" type="submit">
            <i class="fas fa-plus-circle"></i> Ajouter le marché
          </button>
          <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-times-circle"></i> Annuler
          </a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<!-- Effet de focus sur les champs -->
<script>
  document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('focus', function() {
      this.parentElement.querySelector('.input-group-text')?.style.backgroundColor = 'var(--bottle-green)';
    });
    input.addEventListener('blur', function() {
      this.parentElement.querySelector('.input-group-text')?.style.backgroundColor = '';
    });
  });
</script>
</body>
</html>