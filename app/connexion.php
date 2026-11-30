<?php
// Page de connexion
session_start();
require __DIR__ . '/dbconnect.php';

// Déconnexion
if (isset($_GET['disconnect'])) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    header('Location: index.php');
    exit;
}

// Si l'utilisateur est déjà connecté, pas besoin du formulaire
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Vérification des informations de connexion
$loginError = false;
if (isset($_POST['login'], $_POST['password'])) {
    $connection = dbConnect();
    $statement = $connection->prepare('SELECT * FROM user WHERE login = :login');
    $statement->execute(['login' => trim($_POST['login'])]);
    $row = $statement->fetch();

    // Si l'utilisateur existe et que le mot de passe est correct, on le connecte
    if ($row && password_verify($_POST['password'], $row['password'])) {
        $_SESSION['user'] = [
            'id' => $row['idMembre'],
            'login' => $row['login'],
            'role' => $row['role'],
        ];
        session_regenerate_id(true);
        header('Location: index.php');
        exit;
    }
    $loginError = true;
}

$titrePage = 'Connexion';
require __DIR__ . '/header.php';
?>

<section id="connexion">
    <h2>Connexion</h2>

    <!-- Message affiché quand on arrive depuis la page d'inscription -->
    <?php if (isset($_GET['inscrit'])): ?>
        <p>Ton compte a bien été créé, tu peux te connecter.</p>
    <?php endif; ?>

    <?php if ($loginError): ?>
        <p role="alert">Identifiant ou mot de passe incorrect.</p>
    <?php endif; ?>

    <form action="connexion.php" method="post">
        <p>
            <label for="login">Identifiant</label><br>
            <input type="text" name="login" id="login" autocomplete="username" required>
        </p>
        <p>
            <label for="password">Mot de passe</label><br>
            <input type="password" name="password" id="password" autocomplete="current-password" required>
        </p>
        <button type="submit">Se connecter</button>
    </form>

    <p>Pas de compte ? <a href="inscription.php">Crées-en un</a></p>

    <!-- À faire : lien "mot de passe oublié ?" -->
</section>

<?php require __DIR__ . '/footer.php'; ?>
