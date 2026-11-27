    </main>

    <!-- Footer : liens legaux et copyright -->
    <footer>
        <div class="footer-haut">
            <div class="footer-projet">
                <p>Projet de gestion électorale</p>
            </div>
        </div>

        <!-- Liens vers les pages legales -->
        <div class="footer-liens">
            <a href="<?= $dossierProjet ?>/app/cgu.php">Conditions Générales d'Utilisation</a>
            <span aria-hidden="true">|</span>
            <a href="<?= $dossierProjet ?>/app/mentions-legales.php">Mentions Légales</a>
        </div>

        <div class="footer-copyright">
            <p>© <?= date('Y') ?> - MEMEVOTE</p>
        </div>
    </footer>
</body>
</html>
