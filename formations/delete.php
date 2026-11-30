<?php
require_once __DIR__ . '/../database/connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM formations WHERE id_formation = :id');
$stmt->execute([':id' => $id]);
$formation = $stmt->fetch();

if (!$formation) {
    flash('error', 'Formation introuvable.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = $pdo->prepare('DELETE FROM formations WHERE id_formation = :id');
        $delete->execute([':id' => $id]);
        flash('success', 'La formation « ' . $formation['intitule'] . ' » a été supprimée.');
    } catch (PDOException $e) {
        // Clé étrangère : des étudiants ou des modules dépendent de cette formation.
        flash('error', 'Suppression impossible : des étudiants ou des modules sont encore rattachés à cette formation.');
    }
    header('Location: index.php');
    exit;
}

$titre  = 'Supprimer une formation';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Formations</a> / Supprimer</div>

<div class="page-head">
    <div>
        <h1 class="danger-title">Supprimer la formation #<?= (int) $id ?></h1>
        <p>Cette action est définitive. Confirmez-vous la suppression ?</p>
    </div>
</div>

<div class="card">
    <table style="margin-bottom:18px">
        <tbody>
            <tr><th style="width:180px;text-align:left">Intitulé</th><td><strong><?= htmlspecialchars($formation['intitule']) ?></strong></td></tr>
            <tr><th style="text-align:left">Niveau</th><td><?= htmlspecialchars($formation['niveau']) ?></td></tr>
            <tr><th style="text-align:left">Durée</th><td><?= (int) $formation['duree_mois'] ?> mois</td></tr>
            <tr><th style="text-align:left">Frais</th><td><?= number_format((float) $formation['frais'], 2, ',', ' ') ?> DH</td></tr>
        </tbody>
    </table>

    <form method="post" action="delete.php?id=<?= (int) $id ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <div class="form-actions" style="margin-top:0;border-top:none;padding-top:0">
            <button type="submit" class="btn btn-danger">Oui, supprimer définitivement</button>
            <a class="btn btn-ghost" href="index.php">Non, revenir à la liste</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
