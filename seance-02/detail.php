<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();
$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = ?");
$stmt->execute([$id]);
$equipement = $stmt->fetch();
$erreur = [];
$prets = [];
if (!$equipement) {
    http_response_code(404);
    $erreur[] = "Équipement introuvable.";
} else {
    $stmt = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC");
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail équipement | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.html">Navigation</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="index.html">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
    <button id="themeToggle" class="btn btn-outline-secondary btn-sm">
    Mode sombre
    </button>
</nav>

<div class="container my-4">

<main>
    <a href="liste.php" class="text-decoration-none">← Retour à la liste</a>

    <?php foreach ($erreur as $err): ?>
      <div class="alert alert-danger mt-3"><?= e($err) ?></div>
    <?php endforeach; ?>

    <?php if ($equipement): ?>
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <h2 class="h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
          <span class="badge text-bg-<?= $equipement['etat'] === 'Disponible' ? 'success' : ($equipement['etat'] === 'Prêté' ? 'warning' : 'danger') ?>">
            <?= e($equipement['etat']) ?>
          </span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-2">Emprunter</a>
        <?php endif; ?>
      </div>
    </div>

    <h3 class="h5 mb-3">Historique des prêts</h3>
    <?php if (!$prets): ?>
      <p class="text-body-secondary">Aucun prêt pour cet équipement.</p>
    <?php else: ?>
    <ul>
      <?php foreach ($prets as $p): ?>
        <li>
          <?= e($p['emprunteur']) ?> · <?= e($p['date_sortie']) ?> → <?= e($p['date_retour_prevue']) ?>
          <?php if ($p['date_retour_effective']): ?>
            (rendu le <?= e($p['date_retour_effective']) ?>)
          <?php else: ?>
            (pas encore rendu)
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
    <?php endif; ?>
</main>
</div>

  <footer class="text-center text-body-secondary py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const btn = document.getElementById('themeToggle');
  btn.addEventListener('click', () => {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-bs-theme') === 'dark';
    html.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
    btn.textContent = isDark ? 'Mode sombre' : 'Mode clair';
  });
</script>
</body>
</html>