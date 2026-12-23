<?php
require __DIR__ . '/inc/db.php';
$pdo = connecter();

$erreurs = [];
$nom = $email = $sortie = $retour = $remarques = '';

$choisi = (int) ($_GET['equipement'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom       = trim($_POST['nom'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $choisi    = (int) ($_POST['equipement'] ?? 0);
    $sortie    = $_POST['date_sortie'] ?? '';
    $retour    = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    if ($nom === '')                                $erreurs[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "L'adresse e-mail est invalide.";
    if ($sortie === '' || $retour === '')           $erreurs[] = "Les deux dates sont obligatoires.";
    elseif ($retour < $sortie)                      $erreurs[] = "Le retour ne peut pas être antérieur à la sortie.";

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$choisi]);
    if ($stmt->fetchColumn() == 0) $erreurs[] = "Cet équipement n'est pas disponible.";

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                "INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$choisi, $nom, $email, $sortie, $retour, $remarques]);

            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$choisi]);

            $pdo->commit();
            header('Location: detail.php?id=' . $choisi);   // redirection après POST réussi
            exit;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement.";
        }
    }
}

$equipements = $pdo->query("SELECT id, designation FROM equipements WHERE etat = 'Disponible'")->fetchAll();

$titre = 'Nouveau prêt';
$page  = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

<main>
  <h2>Nouveau prêt</h2>

  <?php foreach ($erreurs as $err): ?>
    <div class="alert alert-danger"><?= e($err) ?></div>
  <?php endforeach; ?>

  <form action="" method="post">
    <div class="mb-3">
      <label for="emprunteur">Nom de l'emprunteur</label>
      <input type="text" class="form-control" id="emprunteur" name="nom" value="<?= e($nom) ?>" required>
    </div>
    <div class="mb-3">
      <label for="email">E-mail</label>
      <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
    </div>

    <div class="mb-3">
      <label for="equipement">Équipement</label>
      <select id="equipement" class="form-control" name="equipement">
        <?php foreach ($equipements as $eq): ?>
          <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $choisi ? 'selected' : '' ?>>
            <?= e($eq['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row">
      <div class="col-md-6">
        <label for="date_sortie">Date de sortie</label>
        <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($sortie) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="date_retour">Retour prévu</label>
        <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($retour) ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques">Remarques</label>
      <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($remarques) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </form>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>
