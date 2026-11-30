<?php
require_once __DIR__ . '/../database/connexion.php';

$sql = 'SELECT e.*, f.intitule AS formation, f.niveau
        FROM etudiants e
        INNER JOIN formations f ON f.id_formation = e.id_formation
        ORDER BY e.nom, e.prenom';
$etudiants = $pdo->query($sql)->fetchAll();

$titre  = 'Étudiants';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / Étudiants</div>

<div class="page-head">
    <div>
        <h1>Gestion des étudiants</h1>
        <p>Chaque étudiant est rattaché à une seule formation.</p>
    </div>
    <a class="btn btn-primary" href="create.php">+ Nouvel étudiant</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Formation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$etudiants): ?>
                <tr><td colspan="5" class="empty">Aucun étudiant inscrit pour le moment.</td></tr>
            <?php endif; ?>
            <?php foreach ($etudiants as $e): ?>
                <tr>
                    <td class="num"><?= (int) $e['id_etudiant'] ?></td>
                    <td><strong><?= htmlspecialchars($e['nom']) ?></strong> <?= htmlspecialchars($e['prenom']) ?></td>
                    <td><?= htmlspecialchars($e['email']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($e['formation']) ?></span></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-ghost btn-sm" href="edit.php?id=<?= (int) $e['id_etudiant'] ?>">Modifier</a>
                            <a class="btn btn-danger btn-sm" href="delete.php?id=<?= (int) $e['id_etudiant'] ?>">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
