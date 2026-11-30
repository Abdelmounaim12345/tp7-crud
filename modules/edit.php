<?php
require_once __DIR__ . '/../database/connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM modules WHERE id_module = :id');
$stmt->execute([':id' => $id]);
$module = $stmt->fetch();

if (!$module) {
    flash('error', 'Module introuvable.');
    header('Location: index.php');
    exit;
}

$formations = $pdo->query('SELECT id_formation, intitule FROM formations ORDER BY intitule')->fetchAll();

$erreurs = [];
$donnees = [
    'libelle'       => $module['libelle'],
    'volume_heures' => $module['volume_heures'],
    'id_formation'  => $module['id_formation'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $champ => $valeur) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($donnees['libelle'] === '') {
        $erreurs[] = 'Le libellé du module est obligatoire.';
    }
    if (!ctype_digit((string) $donnees['volume_heures']) || (int) $donnees['volume_heures'] <= 0) {
        $erreurs[] = 'Le volume horaire doit être un nombre entier positif.';
    }

    if (!$erreurs) {
        $update = $pdo->prepare(
            'UPDATE modules
             SET libelle = :libelle, volume_heures = :volume_heures, id_formation = :id_formation
             WHERE id_module = :id'
        );
        $update->execute([
            ':libelle'       => $donnees['libelle'],
            ':volume_heures' => (int) $donnees['volume_heures'],
            ':id_formation'  => (int) $donnees['id_formation'],
            ':id'            => $id,
        ]);

        flash('success', 'Le module a été modifié avec succès.');
        header('Location: index.php');
        exit;
    }
}

$titre  = 'Modifier un module';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Modules</a> / Modifier</div>

<div class="page-head">
    <div>
        <h1>Modifier le module #<?= (int) $id ?></h1>
        <p>Formulaire prérempli avec les valeurs actuelles.</p>
    </div>
</div>

<?php foreach ($erreurs as $e): ?>
    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="card">
    <form method="post" action="edit.php?id=<?= (int) $id ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <div class="form-grid">
            <div class="field full">
                <label for="libelle">Libellé du module</label>
                <input type="text" id="libelle" name="libelle" value="<?= htmlspecialchars($donnees['libelle']) ?>">
            </div>
            <div class="field">
                <label for="volume_heures">Volume horaire (heures)</label>
                <input type="number" id="volume_heures" name="volume_heures" min="1" value="<?= htmlspecialchars($donnees['volume_heures']) ?>">
            </div>
            <div class="field">
                <label for="id_formation">Formation</label>
                <select id="id_formation" name="id_formation">
                    <?php foreach ($formations as $f): ?>
                        <option value="<?= (int) $f['id_formation'] ?>"
                            <?= (string) $donnees['id_formation'] === (string) $f['id_formation'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($f['intitule']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a class="btn btn-ghost" href="index.php">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
