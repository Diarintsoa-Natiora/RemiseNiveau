<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? '' ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

</head>
<body>
    <!-- header pour dire l'entete de la contenu -->
    <?php include __DIR__ . '/header.php'; ?>
    <!-- main pour dire le contenu generale -->
    <main class="container my-4 my-md-5 px-4">
        <h2> <?= $title ?? 'Prêt de matériel' ?></h2>
        <?= $content ?? '' ?>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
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
