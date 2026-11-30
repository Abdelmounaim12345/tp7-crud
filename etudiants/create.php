<?php
require_once __DIR__ . '/../database/connexion.php';

$formations = $pdo->query('SELECT id_formation, intitule FROM formations ORDER BY intitule')->fetchAll();

$erreurs = [];
$donnees = ['nom' => '', 'prenom' => '', 'email' => '', 'id_formation' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $champ => $valeur) {
        $donnees[$champ] = trim($_POST[$champ] ?? '');
    }

    if ($donnees['nom'] === '' || $donnees['prenom'] === '') {
        $erreurs[] = 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse email n’est pas valide.';
    }
    if ($donnees['id_formation'] === '') {
        $erreurs[] = 'Veuillez choisir une formation.';
    }

    if (!$erreurs) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO etudiants (nom, prenom, email, id_formation)
                 VALUES (:nom, :prenom, :email, :id_formation)'
            );
            $stmt->execute([
                ':nom'          => $donnees['nom'],
                ':prenom'       => $donnees['prenom'],
                ':email'        => $donnees['email'],
                ':id_formation' => (int) $donnees['id_formation'],
            ]);

            flash('success', 'L’étudiant ' . $donnees['nom'] . ' ' . $donnees['prenom'] . ' a été ajouté.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $erreurs[] = 'Cet email est déjà utilisé par un autre étudiant.';
        }
    }
}

$titre  = 'Ajouter un étudiant';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Étudiants</a> / Ajouter</div>

<div class="page-head">
    <div>
        <h1>Nouvel étudiant</h1>
        <p>La formation est choisie dans une liste alimentée depuis la table <code>formations</code>.</p>
    </div>
</div>

<?php foreach ($erreurs as $e): ?>
    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="card">
    <form method="post" action="create.php">
        <div class="form-grid">
            <div class="field">
                <label for="nom">Nom <span class="req">*</span></label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($donnees['nom']) ?>" placeholder="Ex. Bennani">
            </div>
            <div class="field">
                <label for="prenom">Prénom <span class="req">*</span></label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($donnees['prenom']) ?>" placeholder="Ex. Sara">
            </div>
            <div class="field full">
                <label for="email">Adresse email <span class="req">*</span></label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($donnees['email']) ?>" placeholder="prenom.nom@centre.ma">
            </div>
            <div class="field full">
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
                <span class="hint">La liste provient de la table <strong>formations</strong> : la base stocke l’identifiant, l’utilisateur choisit un nom.</span>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Enregistrer l’étudiant</button>
            <a class="btn btn-ghost" href="index.php">Annuler</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
