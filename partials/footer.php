<footer class="site-footer">
    <div>
        <a href="index.php#carte">Menu</a>
        <a href="index.php#services">Services</a>
        <a href="contact.php">Nous contacter</a>
    </div>
    <a href="index.php#adresses">VILLIERS-SUR-MARNE - 5 rue des Ecoles 94350<br>Lundi – Dimanche · 10:00 – 20:00</a>
    <div class="footer-base">
        <a href="tel:<?php echo h($site['phone_uri']); ?>"><?php echo h($site['phone_display']); ?></a>
        <a href="mailto:<?php echo h($site['email']); ?>"><?php echo h($site['email']); ?></a>
        <a class="footer-insta" href="https://www.instagram.com/cookingnanaaa" target="_blank" rel="noopener noreferrer" aria-label="Instagram de Cooking Nana"><?php include('images/icons/instagram.svg'); ?></a>
    </div>
    <div class="footer-legal">
        <span>© <?php echo date('Y'); ?> Cooking Nana</span>
        <nav class="footer-legal__links" aria-label="Informations légales">
            <button type="button" data-dialog="legal-dialog">Mentions légales</button>
            <button type="button" data-dialog="privacy-dialog">Protection des données</button>
            <button type="button" data-dialog="cookie-dialog">Modifier les paramètres des cookies</button>
        </nav>
    </div>
</footer>

<dialog class="legal-dialog" id="legal-dialog" aria-labelledby="legal-dialog-title">
    <button type="button" class="legal-dialog__x" data-close aria-label="Fermer"><?php include('images/icons/fermer.svg'); ?></button>
    <h2 id="legal-dialog-title">Mentions légales</h2>
    <dl>
        <dt>Nom de l'établissement</dt><dd>COOKING NANA</dd>
        <dt>Nom et forme juridique de l'entreprise</dt><dd>SAS</dd>
        <dt>Prénom</dt><dd>Kenza</dd>
        <dt>Nom</dt><dd>BOU-RELAM</dd>
        <dt>Adresse</dt><dd>5 RUE DES ECOLES</dd>
        <dt>Code postal</dt><dd>94350</dd>
        <dt>Ville</dt><dd>VILLIERS SUR MARNE</dd>
        <dt>Pays</dt><dd>FRANCE</dd>
        <dt>Numéro de téléphone</dt><dd><a href="tel:+33172502817">+33172502817</a></dd>
        <dt>Adresse e-mail</dt><dd><a href="mailto:cooking.nana.rs@gmail.com">cooking.nana.rs@gmail.com</a></dd>
        <dt>Inscription au registre</dt><dd>INSEE</dd>
        <dt>Numéro d'enregistrement</dt><dd>B 913 279 873</dd>
        <dt>Numéro fiscal local</dt><dd>91327987300016</dd>
        <dt>Capital Social</dt><dd>5000</dd>
    </dl>
    <p class="legal-dialog__actions"><button type="button" class="pill" data-close>Fermer</button></p>
</dialog>

<dialog class="legal-dialog legal-dialog--long" id="privacy-dialog" aria-labelledby="privacy-dialog-title">
    <button type="button" class="legal-dialog__x" data-close aria-label="Fermer"><?php include('images/icons/fermer.svg'); ?></button>
    <h2 id="privacy-dialog-title">Protection des données</h2>
    <div class="legal-dialog__scroll">
        <h3 class="legal-dialog__subtitle">Déclaration de protection des données</h3>
        <?php include('partials/privacy.php'); ?>
    </div>
    <p class="legal-dialog__actions"><button type="button" class="pill" data-close>Fermer</button></p>
</dialog>

<dialog class="legal-dialog" id="cookie-dialog" aria-labelledby="cookie-dialog-title">
    <button type="button" class="legal-dialog__x" data-close aria-label="Fermer"><?php include('images/icons/fermer.svg'); ?></button>
    <h2 id="cookie-dialog-title">Options de confidentialité</h2>
    <form method="dialog" class="cookie-options">
        <p>Nous utilisons des cookies pour rendre nos services aussi attrayants que possible et proposer des fonctionnalités spécifiques. Il s'agit de petits fichiers texte qui sont stockés sur votre ordinateur ou votre appareil. Nous utilisons différents types de cookies, qui peuvent être classés dans les catégories suivantes : nécessaires pour le fonctionnement de notre site Web, pour l'analyse statistique, pour le marketing et pour les réseaux sociaux. Vous pouvez choisir ceux que vous acceptez.</p>
        <div class="cookie-option">
            <h3>Nécessaires</h3>
            <label class="switch"><input type="checkbox" name="necessary" checked disabled><span></span><span class="sr-only">Nécessaires</span></label>
            <p>Ces cookies sont nécessaires pour proposer les fonctionnalités de base de notre site Web, comme les fonctions de sécurité et d'assistance. Certains de nos cookies sont supprimés à la fin de la session de navigation, c'est-à-dire lorsque vous fermez votre navigateur : on les appelle les cookies de session. D'autres restent stockés sur votre appareil et nous permettent de reconnaître votre navigateur lors de votre visite suivante : ce sont les cookies persistants.</p>
        </div>
        <div class="cookie-option">
            <h3>Statistiques</h3>
            <label class="switch"><input type="checkbox" name="statistics"><span></span><span class="sr-only">Statistiques</span></label>
            <p>Afin de mieux comprendre nos clients, nous stockons des données pour les analyser. Ces données nous permettent par exemple de connaître les comportements en matière de clics et d'optimiser ainsi nos services et notre contenu.</p>
        </div>
        <div class="cookie-option">
            <h3>Marketing</h3>
            <label class="switch"><input type="checkbox" name="marketing"><span></span><span class="sr-only">Marketing</span></label>
            <p>Nous autorisons aussi des sociétés tierces à placer des cookies sur nos pages. Les informations recueillies de cette façon peuvent être utilisées pour diffuser des publicités personnalisées sur les réseaux sociaux, par exemple, ou à d'autres fins de marketing. Ces cookies ne sont pas nécessaires au bon fonctionnement des services.</p>
        </div>
        <p>Vous trouverez plus d'informations à ce sujet dans <button type="button" class="text-link" data-dialog="privacy-dialog">notre avis de protection des données</button></p>
        <p class="legal-dialog__actions"><button class="pill">Confirmer et fermer</button></p>
    </form>
</dialog>
