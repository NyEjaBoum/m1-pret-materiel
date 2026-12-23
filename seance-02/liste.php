<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$recherche = trim($_GET['recherche'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
$stmt->execute(['recherche' => "%$recherche%"]);
$equipements = $stmt->fetchAll();

$titre = 'Équipements';
$page  = 'liste';
require __DIR__ . '/inc/header.php';
?>

  <div>
    <h2>Équipements</h2>
    <form method="get" class="mb-3 d-flex gap-2">
      <input type="text" id="searchInput" name="recherche" value="<?= e($recherche) ?>" class="form-control" placeholder="Rechercher un équipement...">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>
    <table class="table table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']); ?></td>
          <td><?= e($eq['designation']); ?></td>
          <td><span class="badge text-bg-success"><?= e($eq['etat']); ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
</div>

  <?php require __DIR__ . '/inc/footer.php'; ?>
