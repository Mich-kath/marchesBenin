<?php
include "connexion.php";
include "menu.php";

$requete = "SELECT * FROM marche";
$execution = mysqli_query($connexion, $requete);

if (!$execution) die("Erreur dans la requête : ".mysqli_error($connexion));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des marchés</title>
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Ajout de Font Awesome pour les icônes -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <style>
    :root {
      --bottle-green: #0B4F3A;
      --bottle-green-light: #1B6D4A;
      --bottle-green-soft: #E8F3E9;
      --bottle-green-pale: #D4E9D7;
      --gold-accent: #C6A43F;
      --bottle-green-dark: #063A2B;
    }
    
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, var(--bottle-green-soft) 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .page-header {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      color: white;
      padding: 30px 0;
      margin-bottom: 40px;
      border-radius: 0 0 50px 50px;
      box-shadow: 0 10px 30px rgba(11, 79, 58, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .page-header::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
      animation: rotate 20s linear infinite;
    }
    
    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    
    .page-header h1 {
      font-weight: 700;
      font-size: 2.5rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
      position: relative;
      z-index: 1;
    }
    
    .page-header h1 i {
      color: var(--gold-accent);
      margin-right: 15px;
    }
    
    .page-header .header-stats {
      position: relative;
      z-index: 1;
      font-size: 1.1rem;
      opacity: 0.9;
    }
    
    .card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 15px 35px rgba(11, 79, 58, 0.1);
      background: white;
      height: 100%;
      position: relative;
    }
    
    .card:hover {
      transform: translateY(-15px) scale(1.02);
      box-shadow: 0 30px 45px rgba(11, 79, 58, 0.2);
    }
    
    .card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--bottle-green), var(--gold-accent), var(--bottle-green));
      transform: scaleX(0);
      transition: transform 0.4s ease;
    }
    
    .card:hover::after {
      transform: scaleX(1);
    }
    
    .card-img-wrapper {
      position: relative;
      overflow: hidden;
      height: 220px;
    }
    
    .card-img-top {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
    }
    
    .card:hover .card-img-top {
      transform: scale(1.1);
    }
    
    .card-img-overlay-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--bottle-green);
      color: white;
      padding: 8px 15px;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      z-index: 2;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255,255,255,0.2);
    }
    
    .card-img-overlay-badge i {
      margin-right: 5px;
      color: var(--gold-accent);
    }
    
    .card-body {
      padding: 25px;
    }
    
    .card-title {
      color: var(--bottle-green);
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 15px;
      border-bottom: 2px solid var(--bottle-green-pale);
      padding-bottom: 10px;
      display: flex;
      align-items: center;
    }
    
    .card-title i {
      color: var(--gold-accent);
      margin-right: 10px;
      font-size: 1.2rem;
    }
    
    .card-text {
      color: #555;
      line-height: 1.6;
      margin-bottom: 20px;
      font-size: 0.95rem;
    }
    
    .info-item {
      display: flex;
      align-items: center;
      margin-bottom: 12px;
      padding: 8px 12px;
      background: var(--bottle-green-soft);
      border-radius: 12px;
      transition: all 0.3s ease;
    }
    
    .info-item:hover {
      background: var(--bottle-green-pale);
      transform: translateX(5px);
    }
    
    .info-icon {
      width: 35px;
      height: 35px;
      background: var(--bottle-green);
      color: white;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      font-size: 1rem;
    }
    
    .info-content {
      flex: 1;
    }
    
    .info-label {
      font-size: 0.75rem;
      color: var(--bottle-green);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }
    
    .info-value {
      font-weight: 600;
      color: #333;
      font-size: 0.95rem;
    }
    
    .card-footer {
      background: white;
      border-top: 2px solid var(--bottle-green-pale);
      padding: 20px;
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }
    
    .btn-modifier {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      flex: 1;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    
    .btn-modifier:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(11, 79, 58, 0.4);
      color: white;
      background: linear-gradient(135deg, var(--bottle-green-light) 0%, var(--bottle-green) 100%);
    }
    
    .btn-supprimer {
      background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      flex: 1;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    
    .btn-supprimer:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
      color: white;
    }
    
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      background: white;
      border-radius: 30px;
      box-shadow: 0 15px 35px rgba(11, 79, 58, 0.1);
    }
    
    .empty-state i {
      font-size: 5rem;
      color: var(--bottle-green-pale);
      margin-bottom: 20px;
    }
    
    .empty-state h3 {
      color: var(--bottle-green);
      font-weight: 600;
      margin-bottom: 15px;
    }
    
    .empty-state p {
      color: #777;
      margin-bottom: 25px;
    }
    
    .btn-ajouter {
      background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%);
      color: white;
      border: none;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: all 0.3s ease;
    }
    
    .btn-ajouter:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(11, 79, 58, 0.3);
      color: white;
    }
    
    .stats-card {
      background: white;
      border-radius: 20px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 10px 25px rgba(11, 79, 58, 0.1);
      display: inline-block;
    }
    
    .stats-card i {
      color: var(--gold-accent);
      margin-right: 10px;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .col-md-4 {
      animation: fadeInUp 0.6s ease-out forwards;
      opacity: 0;
    }
    
    <?php 
    $delay = 0;
    $count = mysqli_num_rows($execution);
    mysqli_data_seek($execution, 0); // Réinitialiser le pointeur
    for($i = 0; $i < $count; $i++): 
    ?>
    .col-md-4:nth-child(<?php echo $i+1; ?>) {
      animation-delay: <?php echo $delay; ?>s;
    }
    <?php 
      $delay += 0.1;
    endfor; 
    ?>
  </style>
</head>
<body>

<div class="page-header text-center">
  <div class="container">
    <h1>
      <i class="fas fa-store-alt"></i>
      Nos Marchés
    </h1>
    <div class="header-stats">
      <i class="fas fa-leaf"></i>
      <?php 
      $total_marches = mysqli_num_rows($execution);
      echo $total_marches . " marché" . ($total_marches > 1 ? "s" : "") . " disponible" . ($total_marches > 1 ? "s" : "");
      ?>
    </div>
  </div>
</div>

<div class="container mt-4">
  
  <?php if (mysqli_num_rows($execution) > 0): ?>
    
    <!-- Statistiques rapides -->
    <div class="text-center mb-5">
      <div class="stats-card">
        <i class="fas fa-chart-line"></i>
        <span class="fw-bold text-success">
          <?php 
          $total_capacite = 0;
          mysqli_data_seek($execution, 0);
          while($row = mysqli_fetch_assoc($execution)) {
            $total_capacite += $row['capacite'];
          }
          mysqli_data_seek($execution, 0);
          echo number_format($total_capacite) . " places au total";
          ?>
        </span>
      </div>
    </div>
    
    <div class="row">
      <?php while ($marche = mysqli_fetch_assoc($execution)): ?>
        <div class="col-md-4 mb-4">
          <div class="card">
            
            <div class="card-img-wrapper">
              <img src="image/<?php echo htmlspecialchars($marche['image']); ?>" 
                   class="card-img-top" 
                   alt="<?php echo htmlspecialchars($marche['nomMarche']); ?>"
                   onerror="this.src='https://via.placeholder.com/300x200?text=Image+non+disponible'">
              
              <div class="card-img-overlay-badge">
                <i class="fas fa-users"></i>
                <?php echo htmlspecialchars($marche['capacite']); ?> places
              </div>
            </div>

            <div class="card-body">
              <h5 class="card-title">
                <i class="fas fa-store"></i>
                <?php echo htmlspecialchars($marche['nomMarche']); ?>
              </h5>
              
              <p class="card-text">
                <i class="fas fa-quote-right" style="color: var(--bottle-green); opacity: 0.3; font-size: 1.2rem;"></i>
                <?php echo htmlspecialchars(substr($marche['description'], 0, 100)) . '...'; ?>
              </p>
              
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Adresse</div>
                  <div class="info-value"><?php echo htmlspecialchars($marche['adresse']); ?></div>
                </div>
              </div>
              
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-phone-alt"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Téléphone</div>
                  <div class="info-value"><?php echo htmlspecialchars($marche['telephone']); ?></div>
                </div>
              </div>
              
              <div class="info-item">
                <div class="info-icon">
                  <i class="fas fa-city"></i>
                </div>
                <div class="info-content">
                  <div class="info-label">Ville</div>
                  <div class="info-value">ID: <?php echo htmlspecialchars($marche['Ville_id']); ?></div>
                </div>
              </div>
            </div>
            
            <div class="card-footer">
              <a href="modifier_marche.php?id=<?php echo $marche['marche_id']; ?>" 
                 class="btn-modifier">
                <i class="fas fa-edit"></i>
                Modifier
              </a>
              <a href="supprimer_marche.php?id=<?php echo $marche['marche_id']; ?>" 
                 class="btn-supprimer"
                 onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce marché ? Cette action est irréversible.')">
                <i class="fas fa-trash-alt"></i>
                Supprimer
              </a>
            </div>
            
          </div>
        </div>
      <?php endwhile; ?>
    </div>
    
  <?php else: ?>
    
    <!-- État vide -->
    <div class="empty-state">
      <i class="fas fa-store-slash"></i>
      <h3>Aucun marché disponible</h3>
      <p>Commencez par ajouter votre premier marché à la liste.</p>
      <a href="ajouter_marche.php" class="btn-ajouter">
        <i class="fas fa-plus-circle"></i>
        Ajouter un marché
      </a>
    </div>
    
  <?php endif; ?>
  
  <!-- Bouton flottant pour ajouter (visible sur tous les écrans) -->
  <a href="ajouter_marche.php" 
     class="btn-ajouter" 
     style="position: fixed; bottom: 30px; right: 30px; z-index: 1000; padding: 15px 25px; border-radius: 50px; box-shadow: 0 10px 25px rgba(11, 79, 58, 0.3);">
    <i class="fas fa-plus-circle"></i>
    Nouveau marché
  </a>
  
</div>

<script src="js/bootstrap.bundle.min.js"></script>

<!-- Script pour les animations supplémentaires -->
<script>
  // Animation au scroll
  document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.card');
    
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.1 });
    
    cards.forEach(card => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(30px)';
      card.style.transition = 'all 0.6s ease-out';
      observer.observe(card);
    });
  });
  
  // Confirmation de suppression améliorée
  document.querySelectorAll('.btn-supprimer').forEach(btn => {
    btn.addEventListener('click', function(e) {
      if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce marché ?\n\nCette action est irréversible et supprimera toutes les données associées.')) {
        e.preventDefault();
      }
    });
  });
</script>

</body>
</html>