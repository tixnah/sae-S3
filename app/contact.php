<?php
// Page de contact
$titrePage = 'Contact';

$erreurs = [];
$valeurs = ['nom' => '', 'email' => '', 'sujet' => '', 'message' => ''];

// Le message a ete envoye si on revient de la redirection 
$messageEnvoye = isset($_GET['envoye']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recupere les champs envoyes
    foreach ($valeurs as $champ => $vide) {
        $valeurs[$champ] = trim($_POST[$champ] ?? '');
    }

    // Verifie les champs cote serveur 
    if ($valeurs['nom'] === '' || $valeurs['sujet'] === '' || $valeurs['message'] === '') {
        $erreurs[] = 'Tous les champs sont obligatoires.';
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if (!$erreurs) {
        // Prepare le message au format texte
        $texte = date('d/m/Y H:i') . "\n"
               . $valeurs['nom'] . ' - ' . $valeurs['email'] . "\n"
               . $valeurs['sujet'] . "\n"
               . $valeurs['message'] . "\n"
               . "---------------------------------------------------------\n";

        // Ajoute le message a la fin du fichier messages.txt (cree s'il n'existe pas)
        file_put_contents(__DIR__ . '/../data/messages.txt', $texte, FILE_APPEND | LOCK_EX);

        // Redirige pour éviter un double envoi si l'utilisateur actualise la page
        header('Location: contact.php?envoye=1');
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<section id="contact">
    <h2>Contact</h2>
    <p>Une question ou une remarque ? Écris-nous avec ce formulaire.</p>

    <div class="contact-contenu">
        <div>

            <!-- Confirmation apres enregistrement du message -->
            <?php if ($messageEnvoye): ?>
                <p>Message envoyé, merci !</p>
            <?php endif; ?>

            <!-- Liste des erreurs de validation -->
            <?php if ($erreurs): ?>
                <ul role="alert">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <!-- Envoie le formulaire en POST a cette meme page -->
            <form action="contact.php" method="post">
                <p>
                    <label for="nom">Nom</label><br>
                    <input type="text" id="nom" name="nom" maxlength="100" required
                           value="<?= htmlspecialchars($valeurs['nom'], ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="email">Adresse e-mail</label><br>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($valeurs['email'], ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="sujet">Sujet</label><br>
                    <input type="text" id="sujet" name="sujet" maxlength="150" required
                           value="<?= htmlspecialchars($valeurs['sujet'], ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="message">Message</label><br>
                    <textarea id="message" name="message" maxlength="5000" required><?= htmlspecialchars($valeurs['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
                </p>
                <button type="submit">Envoyer</button>
            </form>
        </div>

        <!-- FAQ -->
        <aside class="faq">
            <h3>Questions fréquentes</h3>
            <details>
                <summary>Comment participer à une élection ?</summary>
                <p>Choisis un meme et vote pendant la période de l'élection.</p>
            </details>
            <details>
                <summary>Peut-on voter plusieurs fois ?</summary>
                <p>Non, chaque personne ne peut voter qu'une seule fois par élection.</p>
            </details>
            <details>
                <summary>Quand voir les résultats ?</summary>
                <p>Les résultats sont disponibles après la clôture du vote.</p>
            </details>
        </aside>
    </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>