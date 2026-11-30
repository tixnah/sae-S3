<?php
// Header pour toutes les pages du site

// Démarre la session si ce n'est pas déjà fait (nécessaire pour savoir qui est connecté)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

        <!-- Bouton différent selon que l'utilisateur est connecté ou non -->
        <div class="header-actions">
            <?php if (isset($_SESSION['user'])): ?>
                <a href="<?= $dossierProjet ?>/app/connexion.php?disconnect=1">Se déconnecter</a>
            <?php else: ?>
                <a href="<?= $dossierProjet ?>/app/connexion.php">Se connecter</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
