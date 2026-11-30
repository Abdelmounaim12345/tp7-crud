<?php
/**
 * En-tête commun à toutes les pages.
 * Variables attendues : $titre (string) et $prefix ('' ou '../').
 */
$titre  = $titre  ?? 'Centre de formation';
$prefix = $prefix ?? '';
$flash  = function_exists('get_flash') ? get_flash() : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre) ?> — Centre de formation</title>
    <link rel="stylesheet" href="<?= $prefix ?>assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= $prefix ?>index.php">
        <span class="brand-mark">CF</span>
        <span>
            <strong>Centre de Formation</strong>
            <small>Gestion des formations, étudiants et modules</small>
        </span>
    </a>
    <nav class="mainnav">
        <a href="<?= $prefix ?>formations/index.php">Formations</a>
        <a href="<?= $prefix ?>etudiants/index.php">Étudiants</a>
        <a href="<?= $prefix ?>modules/index.php">Modules</a>
    </nav>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>
