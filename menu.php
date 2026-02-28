<nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background: linear-gradient(135deg, var(--bottle-green) 0%, var(--bottle-green-light) 100%); box-shadow: 0 4px 20px rgba(11, 79, 58, 0.3);">
  <div class="container">
    <!-- Logo / Brand avec icône -->
    <a class="navbar-brand" href="index.php" style="font-weight: 700; font-size: 1.5rem; letter-spacing: 0.5px;">
      <i class="fas fa-store-alt me-2" style="color: var(--gold-accent);"></i>
      Marchés du Bénin
    </a>
    
    <!-- Bouton pour mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" 
            style="border: 2px solid rgba(255,255,255,0.3);">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <!-- Menu collapse -->
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item mx-1">
          <a class="nav-link px-3" href="index.php" 
             style="color: white; font-weight: 500; border-radius: 25px; transition: all 0.3s ease;"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)';"
             onmouseout="this.style.backgroundColor='transparent'; this.style.transform='translateY(0)';">
            <i class="fas fa-home me-1"></i> Accueil
          </a>
        </li>
        <li class="nav-item mx-1">
          <a class="nav-link px-3" href="create.php"
             style="color: white; font-weight: 500; border-radius: 25px; transition: all 0.3s ease;"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'; this.style.transform='translateY(-2px)';"
             onmouseout="this.style.backgroundColor='transparent'; this.style.transform='translateY(0)';">
            <i class="fas fa-plus-circle me-1"></i> Ajouter un marché
          </a>
        </li>
        <!-- Séparateur visuel -->
        <li class="nav-item mx-2" style="border-left: 2px solid rgba(255,255,255,0.2); height: 30px; margin-top: 8px;"></li>
        <!-- Badge avec le nombre de marchés (optionnel) -->
        <li class="nav-item">
          <span class="nav-link" style="color: var(--gold-accent); font-weight: 600;">
            <i class="fas fa-leaf"></i>
          </span>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Version avec effets au survol et animation -->
<style>
/* Animation pour le menu */
.navbar {
  animation: slideDown 0.5s ease-out;
  position: relative;
  z-index: 1000;
}

@keyframes slideDown {
  from {
    transform: translateY(-100%);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.navbar .nav-link {
  position: relative;
  overflow: hidden;
}

.navbar .nav-link::after {
  content: '';
  position: absolute;
  bottom: 5px;
  left: 50%;
  width: 0;
  height: 2px;
  background: var(--gold-accent);
  transition: all 0.3s ease;
  transform: translateX(-50%);
}

.navbar .nav-link:hover::after {
  width: 30px;
}

.navbar .nav-link.active {
  background-color: rgba(255,255,255,0.15);
  border-radius: 25px;
}

/* Effet de brillance sur le logo */
.navbar-brand {
  position: relative;
  display: inline-block;
}

.navbar-brand::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s ease;
}

.navbar-brand:hover::before {
  left: 100%;
}

/* Style pour le menu actif */
.nav-item .nav-link.active {
  background-color: rgba(255,215,0,0.2);
  color: white;
  border-radius: 25px;
}
</style>

<!-- Script pour détecter la page active -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Récupérer le nom de la page actuelle
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  
  // Sélectionner tous les liens du menu
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  
  // Parcourir les liens et ajouter la classe active si le href correspond
  navLinks.forEach(link => {
    const linkPage = link.getAttribute('href');
    if (linkPage === currentPage) {
      link.classList.add('active');
    }
  });
});
</script>