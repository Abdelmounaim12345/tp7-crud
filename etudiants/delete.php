<?php
require_once __DIR__ . '/../database/connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT e.*, f.intitule AS formation
                       FROM etudiants e
                       INNER JOIN formations f ON f.id_formation = e.id_formation
                       WHERE e.id_etudiant = :id');
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    flash('error', 'Étudiant introuvable.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delete = $pdo->prepare('DELETE FROM etudiants WHERE id_etudiant = :id');
    $delete->execute([':id' => $id]);

    flash('success', 'L’étudiant ' . $etudiant['nom'] . ' ' . $etudiant['prenom'] . ' a été supprimé.');
    header('Location: index.php');
    exit;
}

$titre  = 'Supprimer un étudiant';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Étudiants</a> / Supprimer</div>

<div class="page-head">
    <div>
        <h1 class="danger-title">Supprimer l’étudiant #<?= (int) $id ?></h1>
        <p>La suppression cible uniquement l’enregistrement sélectionné.</p>
    </div>
</div>

<div class="card">
    <table style="margin-bottom:18px">
        <tbody>
            <tr><th style="width:180px;text-align:left">Nom complet</th><td><strong><?= htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) ?></strong></td></tr>
            <tr><th style="text-align:left">Email</th><td><?= htmlspecialchars($etudiant['email']) ?></td></tr>
            <tr><th style="text-align:left">Formation</th><td><?= htmlspecialchars($etudiant['formation']) ?></td></tr>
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
