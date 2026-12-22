<?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();

    if (!isset($_GET['equipement'])) {
        die('Équipement non spécifié.');
    }

    $equipementId = (int) $_GET['equipement'];
    $equipement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $equipement->execute([$equipementId]);
    $equipement = $equipement->fetch();

    if (!$equipement) {
        http_response_code(404);
        die('Équipement introuvable.');
    }

    $historique = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $historique->execute([$equipementId]);
    $historique = $historique->fetchAll();

   

?>    
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Details d'un prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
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
                        <a class="nav-link " href="liste.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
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
   
    <main class="container my-4 my-md-5 px-4">
        <a href="liste.php" class="btn btn-outline-secondary btn-sm mb-3">← Retour à la liste</a>

        <div class="card mb-4">
            <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <h1 class="h4 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                 <?php
                    $etatClass = $equipement['etat'] === 'Disponible'? 'success' : ($equipement['etat'] ==='En panne'? 'danger' : 'warning');
                 ?>
                <span class="badge rounded-pill text-bg-<?= $etatClass ?>"><?= e($equipement['etat']) ?></span>
            </div>

            <p class="text-body-secondary mb-3">Salle B12 · acheté en 2023</p>
            <?php if($equipement['etat'] === 'Disponible'): ?>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
            <?php else: ?>
                <button type="button" class="btn btn-secondary" disabled>L'Équipement n'est pas disponible</button>
            <?php endif; ?>
            </div>
        </div>

        <section aria-labelledby="titre-historique">
            <h2 id="titre-historique" class="h5 mb-3">Historique des prêts</h2>
            <ul class="list-group">
                <?php if(empty($historique)): ?>
                    <li class="list-group-item">Aucun prêt enregistré pour cet équipement.</li>
                <?php else: ?>
                    <?php foreach($historique as $pret): ?>
                        <li class="list-group-item"><?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?? 'Non précisé' ?></li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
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