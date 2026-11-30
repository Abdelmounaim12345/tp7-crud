<?php
require_once __DIR__ . '/../database/connexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM etudiants WHERE id_etudiant = :id');
$stmt->execute([':id' => $id]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    flash('error', 'Étudiant introuvable.');
    header('Location: index.php');
    exit;
}

$formations = $pdo->query('SELECT id_formation, intitule FROM formations ORDER BY intitule')->fetchAll();

$erreurs = [];
$donnees = [
    'nom'          => $etudiant['nom'],
    'prenom'       => $etudiant['prenom'],
    'email'        => $etudiant['email'],
    'id_formation' => $etudiant['id_formation'],
];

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

    if (!$erreurs) {
        try {
            $update = $pdo->prepare(
                'UPDATE etudiants
                 SET nom = :nom, prenom = :prenom, email = :email, id_formation = :id_formation
                 WHERE id_etudiant = :id'
            );
            $update->execute([
                ':nom'          => $donnees['nom'],
                ':prenom'       => $donnees['prenom'],
                ':email'        => $donnees['email'],
                ':id_formation' => (int) $donnees['id_formation'],
                ':id'           => $id,
            ]);

            flash('success', 'Les informations de l’étudiant ont été mises à jour.');
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $erreurs[] = 'Cet email est déjà utilisé par un autre étudiant.';
        }
    }
}

$titre  = 'Modifier un étudiant';
$prefix = '../';
include __DIR__ . '/../includes/header.php';
?>

<div class="breadcrumb"><a href="../index.php">Accueil</a> / <a href="index.php">Étudiants</a> / Modifier</div>

<div class="page-head">
    <div>
        <h1>Modifier l’étudiant #<?= (int) $id ?></h1>
        <p>Formulaire prérempli avec les données enregistrées dans MySQL.</p>
    </div>
</div>

<?php foreach ($erreurs as $e): ?>
    <div class="alert alert-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="card">
    <form method="post" action="edit.php?id=<?= (int) $id ?>">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <div class="form-grid">
            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($donnees['nom']) ?>">
            </div>
            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($donnees['prenom']) ?>">
            </div>
            <div class="field full">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($donnees['email']) ?>">
            </div>
            <div class="field full">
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
