<?php
$titre = $titre ?? 'Prêt de matériel';
$page  = $page ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Navigation</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $page === 'accueil' ? 'active' : '' ?>" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $page === 'liste' ? 'active' : '' ?>" href="liste.php">Équipements</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $page === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a>
        </li>
      </ul>
    </div>
  </div>
  <button id="themeToggle" class="btn btn-outline-secondary btn-sm">Mode sombre</button>
</nav>
