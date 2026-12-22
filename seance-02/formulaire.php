<?php
    require __DIR__ . '/inc/db.php';
    $pdo = connecter();
    $message ='';
    $erreurs = [];

    $equipements = $pdo->query("SELECT * FROM equipements where etat = 'Disponible' ORDER BY reference")->fetchAll() ;
    
    if($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
        $emprunteur = trim($_POST['emprunteur'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $equipement = $_POST['equipement'] ?? '';
        $date_sortie = $_POST['date_sortie'] ?? '';
        $date_retour = $_POST['date_retour'] ?? '';
        $remarques = trim($_POST['remarques'] ?? '');

        $equipementSelectionne = $equipement ;

        if (empty($emprunteur)) {
            $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
        }

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Une adresse e-mail valide est obligatoire.';
        }

        if (empty($date_sortie) || empty($date_retour)) {
            $erreurs[] = 'Les deux dates (sortie et retour prévu) sont obligatoires.';
        } elseif ($date_retour < $date_sortie) {
            $erreurs[] = 'La date de retour prévu ne peut pas être antérieure à la date de sortie.';
        }

        if (empty($equipement)) {
            $erreurs[] = 'Veuillez sélectionner un équipement.';
        } else {
            $check = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
            $check->execute([$equipement]);
            
            if (!$check->fetch()) {
                $erreurs[] = 'L\'équipement sélectionné n\'est pas disponible.';
            }
        }

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();
            
                $stmt = $pdo->prepare(
                    'INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) 
                    VALUES (?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques]);

                $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$equipement]);

                $message = 'Prêt enregistré avec succès !';
                $pdo->commit();

                header('Location: detail.php?equipement=' . urlencode($equipement));
                exit;
            } catch (PDOException $e) {
                $erreurs[] = 'Une erreur s\'est produite lors de la transaction.';
            }
        }

    } else {
        $equipementSelectionne = $_GET['equipement'] ?? '';
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- header pour dire l'entete de la contenu -->
    <?php include __DIR__ . '/inc/header.php'; ?>
    <main class="container my-4 my-md-5 px-4">
        <h2>Nouveau prêt</h2>
        <?php if ($erreurs): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach($erreurs as $error):?>
                    <p><?= $error ?></p>
                <?php endforeach ?>
            </div>
        <?php endif; ?>
        <form action="" method="post">
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($_POST['emprunteur'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" class="form-control" name="equipement" value="<?= e($_POST['equipement'] ?? '') ?>" required>
                <?php if(empty($equipements)): ?>
                    <option value="">Aucun équipement disponible</option>
                <?php endif; ?>
                <?php foreach ($equipements as $e): ?>
                    <option value="<?= $e['id'] ?>"
                    <?= ((int) $e['id'] === (int) $equipementSelectionne) ? 'selected' : '' ?>>
                        <?= e($e['reference']) ?> - <?= e($e['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($_POST['date_sortie'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($_POST['date_retour'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="remarques"class="form-label">Remarques</label>
                <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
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