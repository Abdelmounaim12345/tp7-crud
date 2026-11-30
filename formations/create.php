<?php
require_once __DIR__ . '/../database/connexion.php';

$erreurs = [];
$donnees = ['intitule' => '', 'niveau' => '', 'duree_mois' => '', 'frais' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $champ => $valeur) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($donnees['intitule'] === '') {
        $erreurs[] = 'L’intitulé de la formation est obligatoire.';
    }
    if ($donnees['niveau'] === '') {
        $erreurs[] = 'Le niveau est obligatoire.';
    }
    if (!ctype_digit($donnees['duree_mois']) || (int) $donnees['duree_mois'] <= 0) {
        $erreurs[] = 'La durée doit être un nombre de mois positif.';
    }
    if (!is_numeric($donnees['frais']) || (float) $donnees['frais'] < 0) {
        $erreurs[] = 'Les frais doivent être un montant valide.';
    }

    if (!$erreurs) {
        $stmt = $pdo->prepare(
            'INSERT INTO formations (intitule, niveau, duree_mois, frais)
             VALUES (:intitule, :niveau, :duree_mois, :frais)'
        );
        $stmt->execute([
            ':intitule'   => $donnees['intitule'],
            ':niveau'     => $donnees['niveau'],
            ':duree_mois' => (int) $donnees['duree_mois'],
            ':frais'      => (float) $donnees['frais'],
        ]);

        flash('success', 'La formation « ' . $donnees['intitule'] . ' » a été ajoutée avec succès.');
        header('Location: index.php');
        exit;
    }
}

$titre  = 'Ajouter une formation';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Formations</a> / Ajouter</div>

<div class="page-head">
    <div>
        <h1>Nouvelle formation</h1>
        <p>Renseignez les informations de la formation à ajouter.</p>
    </div>
</div>

<?php foreach ($erreurs as $e): ?>
    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="card">
    <form method="post" action="create.php">
        <div class="form-grid">
            <div class="field full">
                <label for="intitule">Intitulé de la formation <span class="req">*</span></label>
                <input type="text" id="intitule" name="intitule" value="<?= htmlspecialchars($donnees['intitule']) ?>"
                       placeholder="Ex. Développement Web Full Stack">
            </div>
            <div class="field">
                <label for="niveau">Niveau <span class="req">*</span></label>
                <input type="text" id="niveau" name="niveau" value="<?= htmlspecialchars($donnees['niveau']) ?>"
                       placeholder="Ex. Licence 3">
            </div>
            <div class="field">
                <label for="duree_mois">Durée (mois) <span class="req">*</span></label>
                <input type="number" id="duree_mois" name="duree_mois" min="1"
                       value="<?= htmlspecialchars($donnees['duree_mois']) ?>" placeholder="Ex. 12">
            </div>
            <div class="field">
                <label for="frais">Frais annuels (DH) <span class="req">*</span></label>
                <input type="number" id="frais" name="frais" min="0" step="0.01"
                       value="<?= htmlspecialchars($donnees['frais']) ?>" placeholder="Ex. 18000">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer la formation</button>
            <a class="btn btn-ghost" href="index.php">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
