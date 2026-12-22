<?php
    require __DIR__ . '/inc/db.php';

    $search = trim($_GET['q'] ?? '');
    $pdo = connecter();
    if($search !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
        $stmt->execute(["%$search%"]);
        $equipements = $stmt->fetchAll();

        //  $stmt = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%$search%' ORDER BY reference");
        // $equipements = $stmt->fetchAll();
    } else {
       $stmt = $pdo->query('SELECT * FROM equipements  ORDER BY reference');
       $equipements = $stmt->fetchAll();
    }
    $message = $_GET['message'] ?? '';

?>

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
    <?php include __DIR__ . '/inc/header.php'; ?>
    <!-- main pour dire le contenu generale -->
    <main class="container my-4 my-md-5 px-4">
        <?php if ($message): ?>
            <div class="alert alert-success" role="alert">
                <?= e($message) ?>
            </div>
        <?php endif; ?>
        <h2>Équipements</h2>
        <div class="mt-4 mb-3">
            <form action="" method="get">
                <div class="input-group">
                    <input type="text"  name="q" placeholder="Rechercher un équipement..." value="<?= e($_GET['search'] ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
                </div>
            </form>
        </div>
        <table class="table table-striped table-hover">
        <thead>
            <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($equipements)): ?>
                <tr>
                    <td colspan="4" class="text-center">Aucun équipement disponible.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <?php
                        $etatClass = $eq['etat'] === 'Disponible'? 'success' : ($eq['etat'] ==='En panne'? 'danger' : 'warning');
                    ?>
                    <td><span class="badge text-bg-<?= $etatClass ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="detail.php?equipement=<?= (int) $eq['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        </table>
    </main>
    <?php include __DIR__ . '/inc/footer.php'; ?>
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
