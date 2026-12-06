<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <a class="navbar-brand" href="/gestion_etudiants/dashboard.php">
        Gestion Etudiants
    </a>

    <div class="d-flex flex-wrap align-items-center">

      <ul class="navbar-nav me-3 d-flex flex-row gap-3">

        <li class="nav-item">
          <a class="nav-link" href="/gestion_etudiants/dashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/gestion_etudiants/etudiants/liste.php">Etudiants</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/gestion_etudiants/cours/liste.php">Cours</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="/gestion_etudiants/notes/liste.php">Notes</a>
        </li>

      </ul>

      <span class="text-white me-3">
        <?= htmlspecialchars($_SESSION['nom']) ?>
      </span>

      <a href="/gestion_etudiants/auth/logout.php" class="btn btn-danger btn-sm">
        Logout
      </a>

    </div>

  </div>
</nav>