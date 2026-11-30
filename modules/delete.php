<?php
require_once __DIR__ . '/../database/connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT m.*, f.intitule AS formation
                       FROM modules m
                       INNER JOIN formations f ON f.id_formation = m.id_formation
                       WHERE m.id_module = :id');
$stmt->execute([':id' => $id]);
$module = $stmt->fetch();

if (!$module) {
    flash('error', 'Module introuvable.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete = $pdo->prepare('DELETE FROM modules WHERE id_module = :id');
    $delete->execute([':id' => $id]);

    flash('success', 'Le module « ' . $module['libelle'] . ' » a été supprimé.');
    header('Location: index.php');
    exit;
}

$titre  = 'Supprimer un module';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Modules</a> / Supprimer</div>

<div class="page-head">
    <div>
        <h1 class="danger-title">Supprimer le module #<?= (int) $id ?></h1>
        <p>Vérifiez qu’il s’agit bien du module souhaité.</p>
    </div>
</div>

<div class="card">
    <table style="margin-bottom:18px">
        <tbody>
            <tr><th style="width:180px;text-align:left">Libellé</th><td><strong><?= htmlspecialchars($module['libelle']) ?></strong></td></tr>
            <tr><th style="text-align:left">Volume horaire</th><td><?= (int) $module['volume_heures'] ?> heures</td></tr>
            <tr><th style="text-align:left">Formation</th><td><?= htmlspecialchars($module['formation']) ?></td></tr>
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
