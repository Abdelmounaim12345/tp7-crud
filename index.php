<?php
require_once __DIR__ . '/database/connexion.php';

$nbFormations = (int) $pdo->query('SELECT COUNT(*) FROM formations')->fetchColumn();
$nbEtudiants  = (int) $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn();
$nbModules    = (int) $pdo->query('SELECT COUNT(*) FROM modules')->fetchColumn();

$titre  = 'Accueil';
$prefix = '';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Tableau de bord du centre de formation</h1>
    <p>
        Cette application permet de gérer les <strong>formations</strong> proposées par le centre,
        les <strong>étudiants</strong> inscrits et les <strong>modules</strong> rattachés à chaque formation.
        Chaque espace propose les opérations CRUD complètes (consulter, ajouter, modifier, supprimer).
    </p>
</section>

<div class="cards-grid">
    <a class="card entity-card" href="formations/index.php">
        <div class="icon">🎓</div>
        <h3>Formations</h3>
        <p>Créer et gérer les formations du centre : intitulé, niveau, durée et frais.</p>
        <span class="count"><?= $nbFormations ?> formation(s) enregistrée(s)</span>
    </a>

    <a class="card entity-card" href="etudiants/index.php">
        <div class="icon">👤</div>
        <h3>Étudiants</h3>
        <p>Inscrire les étudiants et les rattacher à une formation existante.</p>
        <span class="count"><?= $nbEtudiants ?> étudiant(s) inscrit(s)</span>
    </a>

    <a class="card entity-card" href="modules/index.php">
        <div class="icon">📚</div>
        <h3>Modules</h3>
        <p>Organiser les modules et leur volume horaire par formation.</p>
        <span class="count"><?= $nbModules ?> module(s) au programme</span>
    </a>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
