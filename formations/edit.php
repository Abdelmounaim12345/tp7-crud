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

$erreurs = [];
$donnees = [
    'intitule'   => $formation['intitule'],
    'niveau'     => $formation['niveau'],
    'duree_mois' => $formation['duree_mois'],
    'frais'      => $formation['frais'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $champ => $valeur) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($donnees['intitule'] === '') {
        $erreurs[] = 'L’intitulé de la formation est obligatoire.';
    }
    if (!ctype_digit((string) $donnees['duree_mois']) || (int) $donnees['duree_mois'] <= 0) {
        $erreurs[] = 'La durée doit être un nombre de mois positif.';
    }
    if (!is_numeric($donnees['frais']) || (float) $donnees['frais'] < 0) {
        $erreurs[] = 'Les frais doivent être un montant valide.';
    }

    if (!$erreurs) {
        $update = $pdo->prepare(
            'UPDATE formations
             SET intitule = :intitule, niveau = :niveau, duree_mois = :duree_mois, frais = :frais
             WHERE id_formation = :id'
        );
        $update->execute([
            ':intitule'   => $donnees['intitule'],
            ':niveau'     => $donnees['niveau'],
            ':duree_mois' => (int) $donnees['duree_mois'],
            ':frais'      => (float) $donnees['frais'],
            ':id'         => $id,
        ]);

        flash('success', 'La formation a été modifiée avec succès.');
        header('Location: index.php');
        exit;
    }
}

$titre  = 'Modifier une formation';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Formations</a> / Modifier</div>

<div class="page-head">
    <div>
        <h1>Modifier la formation #<?= (int) $id ?></h1>
        <p>Les champs sont préremplis avec les données actuelles.</p>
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
                <label for="intitule">Intitulé de la formation <span class="req">*</span></label>
                <input type="text" id="intitule" name="intitule" value="<?= htmlspecialchars($donnees['intitule']) ?>">
            </div>
            <div class="field">
                <label for="niveau">Niveau</label>
                <input type="text" id="niveau" name="niveau" value="<?= htmlspecialchars($donnees['niveau']) ?>">
            </div>
            <div class="field">
                <label for="duree_mois">Durée (mois)</label>
                <input type="number" id="duree_mois" name="duree_mois" min="1" value="<?= htmlspecialchars($donnees['duree_mois']) ?>">
            </div>
            <div class="field">
                <label for="frais">Frais annuels (DH)</label>
                <input type="number" id="frais" name="frais" min="0" step="0.01" value="<?= htmlspecialchars($donnees['frais']) ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a class="btn btn-ghost" href="index.php">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
