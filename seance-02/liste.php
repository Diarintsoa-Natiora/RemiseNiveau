<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

</head>
<body>
    <!-- header pour dire l'entete de la contenu -->
     <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Prêt Matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active " aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link "  href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                    <button
                        type="button"
                        id="theme-toggle"
                        class="btn btn-outline-secondary ms-auto btn-sm ms-md-2 mt-2 mt-md-0"
                        aria-pressed="false"
                    >
                        Mode sombre
                    </button>
                </div>
            </div>
        </nav>
    </header>
    <!-- main pour dire le contenu generale -->
    <main class="container my-4 my-md-5 px-4">
        <h2>Équipements</h2>
        <table class="table table-striped table-hover">
        <thead>
            <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php?code=VP-001" class="btn btn-outline-primary btn-sm">Voir</a></td>
            </tr>
            <!-- à ajouter : 3 autres équipements -->
            <tr>
            <td>CHD-001</td><td>Cable HDMI</td><td><span class="badge text-bg-warning">Prêté</span></td>
            <td><a href="detail.php?code=CHD-001" class="btn btn-outline-primary btn-sm">Voir</a></td>
            </tr>
            <tr>
            <td>OD-001</td><td>Ordinateur</td><td><span class="badge text-bg-danger">En panne</span></td>
            <td><a href="detail.php?code=OD-001" class="btn btn-outline-primary btn-sm" >Voir</a></td>
            </tr>
            <tr>
            <td>MC-001</td><td>Micro</td><td><span class="badge text-bg-success">Disponible</span></td>
            <td><a href="detail.php?code=MC-001" class="btn btn-outline-primary btn-sm">Voir</a></td>
            </tr>
        </tbody>
        </table>
    </main>
    <footer class="border-top mt-4 mt-md-5 py-3 bg-body-tertiary">
        <div class="container text-center text-body-secondary small">
            <p class="mb-0">© 2026 ITUniversity</p>
        </div>
    </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script>
  const toggleBtn = document.getElementById('theme-toggle');
  const root = document.documentElement;

  function syncThemeUI() {
    const isDark = root.getAttribute('data-bs-theme') === 'dark';
    if (toggleBtn) {
      toggleBtn.textContent = isDark ? 'Mode clair' : 'Mode sombre';
      toggleBtn.setAttribute('aria-pressed', String(isDark));
    }
  }

  const saved = localStorage.getItem('bs-theme');
  if (saved === 'dark' || saved === 'light') {
    root.setAttribute('data-bs-theme', saved);
  }
  syncThemeUI();

  toggleBtn?.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    localStorage.setItem('bs-theme', next);
    syncThemeUI();
  });
</script>
</body>
</html>
