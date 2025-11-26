<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  /* Fix alignment issues */
  .navbar-custom {
    background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(240,242,245,0.9) 100%);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    padding: 0.5rem 1rem; /* Adjusted padding */
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
  }

  /* Ensure proper container alignment */
  .navbar > .container-fluid {
    padding-left: 0;
    padding-right: 0;
    margin-left: 0;
    margin-right: 0;
  }

  /* Fix brand alignment */
  .navbar-brand-custom {
    font-weight: 700;
    font-size: 1.5rem;
    background: linear-gradient(to right, #FF0000, #687796);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    transition: all 0.3s ease;
    padding: 0;
    margin-left: 1rem; /* Consistent margin */
  }
  .navbar-brand-custom:hover {
    transform: scale(1.03);
  }

  /* Fix nav item alignment */
  .navbar-nav {
    margin-right: 1rem; /* Balanced spacing */
  }

  .nav-link-custom {
    color: rgba(104, 119, 150, 0.9) !important;
    font-weight: 500;
    margin: 0 0.5rem;
    padding: 0.5rem 1rem !important;
    border-radius: 8px;
    transition: all 0.3s ease;
    position: relative;
  }
  
  .nav-link-custom:hover {
    color: #FF0000 !important;
    background: rgba(255, 0, 0, 0.05);
    transform: translateY(-2px);
  }
  
  .nav-link-custom::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: linear-gradient(to right, #FF0000, #687796);
    transition: width 0.3s ease;
  }

  /* Mobile menu alignment fix */
  @media (max-width: 991.98px) {
    .navbar-collapse {
      padding-left: 1rem;
      background: rgba(255,255,255,0.95);
      margin-top: 0.5rem;
      border-radius: 8px;
    }
  }
</style>

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand navbar-brand-custom" href="index.php?action=home">
      <i class="fas fa-sync me-2"></i>Synked
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link nav-link-custom" href="index.php?action=profile">
            <i class="fas fa-user me-2"></i>Mon Profil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom" href="index.php?action=logout">
            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Add this to prevent content from hiding behind fixed navbar -->
<style>
  body {
    padding-top: 60px;
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>