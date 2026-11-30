<?php
require_once __DIR__ . '/../database/connexion.php';

$formations = $pdo->query('SELECT id_formation, intitule FROM formations ORDER BY intitule')->fetchAll();

$erreurs = [];
$donnees = ['libelle' => '', 'volume_heures' => '', 'id_formation' => ''];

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
    if ($donnees['id_formation'] === '') {
        $erreurs[] = 'Veuillez choisir la formation du module.';
    }

    if (!$erreurs) {
        $stmt = $pdo->prepare(
            'INSERT INTO modules (libelle, volume_heures, id_formation)
             VALUES (:libelle, :volume_heures, :id_formation)'
        );
        $stmt->execute([
            ':libelle'       => $donnees['libelle'],
            ':volume_heures' => (int) $donnees['volume_heures'],
            ':id_formation'  => (int) $donnees['id_formation'],
        ]);

        flash('success', 'Le module « ' . $donnees['libelle'] . ' » a été ajouté.');
        header('Location: index.php');
        exit;
    }
}

$titre  = 'Ajouter un module';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Modules</a> / Ajouter</div>

<div class="page-head">
    <div>
        <h1>Nouveau module</h1>
        <p>Rattachez le module à une formation existante.</p>
    </div>
</div>

<?php foreach ($erreurs as $e): ?>
    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="card">
    <form method="post" action="create.php">
        <div class="form-grid">
            <div class="field full">
                <label for="libelle">Libellé du module <span class="req">*</span></label>
                <input type="text" id="libelle" name="libelle" value="<?= htmlspecialchars($donnees['libelle']) ?>"
                       placeholder="Ex. PHP &amp; MySQL avec PDO">
            </div>
            <div class="field">
                <label for="volume_heures">Volume horaire (heures) <span class="req">*</span></label>
                <input type="number" id="volume_heures" name="volume_heures" min="1"
                       value="<?= htmlspecialchars($donnees['volume_heures']) ?>" placeholder="Ex. 60">
            </div>
            <div class="field">
                <label for="id_formation">Formation <span class="req">*</span></label>
                <select id="id_formation" name="id_formation">
                    <option value="">— Choisir une formation —</option>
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
            <button type="submit" class="btn btn-primary">Enregistrer le module</button>
            <a class="btn btn-ghost" href="index.php">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
