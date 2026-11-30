<?php
// Page d'inscription
// Test : login : electeur, mdp : electeurTest
session_start();
require __DIR__ . '/dbconnect.php';

// Si l'utilisateur est déjà connecté, pas besoin de s'inscrire
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Initialisation des variables
$erreurs = [];
$email = '';
$login = '';
$role = 'electeur';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $connection = dbConnect();

    // Récupère les champs envoyés
    $email = trim($_POST['email'] ?? '');
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $role = $_POST['role'] ?? '';

    // Vérifie les champs côté serveur
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($login === '' || strlen($login) > 50) {
        $erreurs[] = 'Le pseudo est obligatoire (50 caractères maximum).';
    }
    if (strlen($password) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($password !== $passwordConfirm) {
        $erreurs[] = 'Les mots de passe ne correspondent pas.';
    }
    // Seuls ces deux rôles peuvent être choisis (admin ne doit pas être possible ici)
    if ($role !== 'electeur' && $role !== 'candidat') {
        $erreurs[] = 'Choisis un type de profil.';
    }
    if (!isset($_POST['cgu'])) {
        $erreurs[] = "Tu dois accepter les conditions générales d'utilisation.";
    }

    if (!$erreurs) {
        // Vérifie que le pseudo et l'e-mail ne sont pas déjà utilisés
        $statement = $connection->prepare('SELECT login, email FROM user WHERE login = :login OR email = :email');
        $statement->execute(['login' => $login, 'email' => $email]);
        foreach ($statement->fetchAll() as $row) {
            if ($row['login'] === $login) {
                $erreurs[] = 'Ce pseudo est déjà utilisé.';
            }
            if ($row['email'] === $email) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }
    }

    if (!$erreurs) {
        // Crée le compte avec le mot de passe haché (jamais en clair !)
        $statement = $connection->prepare(
            'INSERT INTO user (login, password, email, role) VALUES (:login, :password, :email, :role)');
        $statement->execute([
            'login' => $login,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'email' => $email,
            'role' => $role,
        ]);

        // Envoie vers la page de connexion avec un message de confirmation
        header('Location: connexion.php?inscrit=1');
        exit;
    }
}

$titrePage = 'Inscription';
require __DIR__ . '/header.php';
?>

<section id="inscription">
    <h2>Inscription</h2>

    <!-- Liste des erreurs -->
    <?php if ($erreurs): ?>
        <ul role="alert">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="inscription.php" method="post">
        <p>
            <label for="email">Adresse e-mail</label><br>
            <input type="email" name="email" id="email" autocomplete="email" required
                   value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="login">Pseudo</label><br>
            <input type="text" name="login" id="login" autocomplete="username" maxlength="50" required
                   value="<?= htmlspecialchars($login, ENT_QUOTES, 'UTF-8') ?>">
        </p>
        <p>
            <label for="password">Mot de passe (8 caractères minimum)</label><br>
            <input type="password" name="password" id="password" autocomplete="new-password" minlength="8" required>
        </p>
        <p>
            <label for="password_confirm">Confirmation du mot de passe</label><br>
            <input type="password" name="password_confirm" id="password_confirm" autocomplete="new-password" minlength="8" required>
        </p>

        <!-- Type de profil -->
        <fieldset>
            <legend>Type de profil</legend>
            <label>
                <input type="radio" name="role" value="electeur" <?= $role === 'electeur' ? 'checked' : '' ?>>
                Électeur : je vote pour les memes
            </label><br>
            <label>
                <input type="radio" name="role" value="candidat" <?= $role === 'candidat' ? 'checked' : '' ?>>
                Candidat : je propose un meme
            </label>
        </fieldset>

        <p>
            <label>
                <input type="checkbox" name="cgu" required>
                J'accepte les <a href="cgu.php">conditions générales d'utilisation</a>
            </label>
        </p>

        <button type="submit">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Connecte-toi</a></p>
</section>

<?php require __DIR__ . '/footer.php'; ?>
