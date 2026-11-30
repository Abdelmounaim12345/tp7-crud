<?php
require_once __DIR__ . '/../database/connexion.php';

$sql = 'SELECT f.*,
               (SELECT COUNT(*) FROM etudiants e WHERE e.id_formation = f.id_formation) AS nb_etudiants,
               (SELECT COUNT(*) FROM modules m  WHERE m.id_formation  = f.id_formation) AS nb_modules
        FROM formations f
        ORDER BY f.intitule';
$formations = $pdo->query($sql)->fetchAll();

$titre  = 'Formations';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / Formations</div>

<div class="page-head">
    <div>
        <h1>Gestion des formations</h1>
        <p>Liste des formations proposées par le centre de formation.</p>
    </div>
    <a class="btn btn-primary" href="create.php">+ Nouvelle formation</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Intitulé</th>
                    <th>Niveau</th>
                    <th>Durée</th>
                    <th>Frais</th>
                    <th>Étudiants</th>
                    <th>Modules</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$formations): ?>
                <tr><td colspan="8" class="empty">Aucune formation enregistrée pour le moment.</td></tr>
            <?php endif; ?>
            <?php foreach ($formations as $f): ?>
                <tr>
                    <td class="num"><?= (int) $f['id_formation'] ?></td>
                    <td><strong><?= htmlspecialchars($f['intitule']) ?></strong></td>
                    <td><span class="badge"><?= htmlspecialchars($f['niveau']) ?></span></td>
                    <td><?= (int) $f['duree_mois'] ?> mois</td>
                    <td><?= number_format((float) $f['frais'], 2, ',', ' ') ?> DH</td>
                    <td><?= (int) $f['nb_etudiants'] ?></td>
                    <td><?= (int) $f['nb_modules'] ?></td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-ghost btn-sm" href="edit.php?id=<?= (int) $f['id_formation'] ?>">Modifier</a>
                            <a class="btn btn-danger btn-sm" href="delete.php?id=<?= (int) $f['id_formation'] ?>">Supprimer</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
