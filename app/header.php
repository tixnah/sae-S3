<?php
// Header pour toutes les pages du site
$titrePage = isset($titrePage) ? htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') : 'Accueil';
$dossierProjet = '/sae_s3';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= $dossierProjet ?>/style.css">
    <title><?= $titrePage ?> - MEMEVOTE</title>
</head>

<body>
    <header>
        <h1 class="nom"><a href="<?= $dossierProjet ?>/app/index.php">MEMEVOTE</a></h1>

        <!-- Navigation principale avec les liens vers l’accueil et la page de contact -->
        <nav aria-label="Navigation principale">
            <ul>
                <li><a href="<?= $dossierProjet ?>/app/index.php">Accueil</a></li>
                <li><a href="<?= $dossierProjet ?>/app/contact.php">Contact</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="<?= $dossierProjet ?>/app/candidat.php">Se présenter</a>
            <a href="<?= $dossierProjet ?>/app/connexion.php">Se connecter</a>
        </div>
    </header>

    <main>
