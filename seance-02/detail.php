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

$titre = 'Détail équipement';
$page  = 'liste';
require __DIR__ . '/inc/header.php';
?>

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
          <?= e($p['emprunteur']) ?> ·<?= e($p['date_sortie']) ?> → <?= e($p['date_retour_prevue']) ?>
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

  <?php require __DIR__ . '/inc/footer.php'; ?>
