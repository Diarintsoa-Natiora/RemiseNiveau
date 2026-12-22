<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $message ='';
    $erreurs = [];

    
    if($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        $id = $_POST['id'] ?? '';
        $date_retour_effective = $_POST['date_retour_effective'] ?? '';
        $equipement_id = $_POST['equipement'] ?? '';

        $prets = $pdo->prepare("SELECT * FROM prets WHERE id = ?");
        $prets->execute([$id]);
        $pret = $prets->fetch();

        if (empty($date_retour_effective)) {
            $erreurs[] = 'La date de retour effectif est obligatoire.';
        } elseif ($date_retour_effective < $pret['date_sortie']) {
            $erreurs[] = 'La date de retour effectif ne peut pas être antérieure à la date de sortie.';
        }

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();
               
                $stmt =$pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL");
                $stmt->execute([$date_retour_effective, $id]);

                $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([$equipement_id]);

                $message = 'Retour de prêt enregistré avec succès !';
                $pdo->commit();

                header('Location: liste.php?message=' . urlencode($message));
                exit;
            } catch (PDOException $e) {
                $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
            }
        }

    }else {
        $id = $_GET['pret'] ?? 4;
        $pret = $pdo->prepare("SELECT * FROM prets where id = ? ");
        $pret->execute([$id]);
        $pret = $pret->fetch();
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Retour d'un prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- header pour dire l'entete de la contenu -->
    <?php include __DIR__ . '/inc/header.php'; ?>
    <main class="container my-4 my-md-5 px-4">
        <h2>Retour d'un prêt</h2>
        <?php if ($erreurs): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach($erreurs as $error):?>
                    <p><?= $error ?></p>
                <?php endforeach ?>
            </div>
        <?php endif; ?>
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> -> <?= e($pret['date_retour_prevue']) ?></h3>
                <p class="card-text">Équipement : <?= e($pret['equipement_id']) ?></p>
            </div>
        </div>
        <div class="mt-3 mb-3">
            <form action="" method="post">
                <input type="hidden" name="id" value="<?= e($pret['id']) ?>">
                <input type="hidden" name="equipement" value="<?= e($pret['equipement_id']) ?>">
                <div class="mb-3">
                    <label for="date_retour_effective" class="form-label">Retour effectif</label>
                    <input type="date" class="form-control" id="date_retour_effective" name="date_retour_effective" value="<?= e($_POST['date_retour_effective'] ?? '') ?>" required>
                </div>
            
                <button type="submit" class="btn btn-primary">Enregistrer le retour du prêt</button>
            </form>
        </div>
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