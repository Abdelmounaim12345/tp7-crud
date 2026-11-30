<?php
require_once __DIR__ . '/../database/connexion.php';

$sql = 'SELECT m.*, f.intitule AS formation
        FROM modules m
        INNER JOIN formations f ON f.id_formation = m.id_formation
        ORDER BY f.intitule, m.libelle';
$modules = $pdo->query($sql)->fetchAll();

$titre  = 'Modules';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / Modules</div>

<div class="page-head">
    <div>
        <h1>Gestion des modules</h1>
        <p>Chaque module appartient à une seule formation.</p>
    </div>
    <a class="btn btn-primary" href="create.php">+ Nouveau module</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Libellé</th>
                    <th>Volume horaire</th>
                    <th>Formation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$modules): ?>
                <tr><td colspan="5" class="empty">Aucun module enregistré pour le moment.</td></tr>
            <?php endif; ?>
            <?php foreach ($modules as $m): ?>
                <tr>
                    <td class="num"><?= (int) $m['id_module'] ?></td>
                    <td><strong><?= htmlspecialchars($m['libelle']) ?></strong></td>
                    <td><span class="badge green"><?= (int) $m['volume_heures'] ?> h</span></td>
                    <td><?= htmlspecialchars($m['formation']) ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-ghost btn-sm" href="edit.php?id=<?= (int) $m['id_module'] ?>">Modifier</a>
                            <a class="btn btn-danger btn-sm" href="delete.php?id=<?= (int) $m['id_module'] ?>">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
