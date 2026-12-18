<header class="site-header">
    <a class="brand" href="index.php#top" aria-label="Cooking Nana, accueil">
        <img class="brand__logo" src="<?php echo h($site['logo']); ?>" alt="Cooking Nana">
    </a>

    <nav class="main-links" aria-label="Navigation principale">
        <a href="index.php#carte">Menu</a>
        <a href="index.php#adresses">Accès</a>
        <a href="index.php#adresses">Horaires d'ouverture</a>
        <a href="index.php#services">Services</a>
        <a href="contact.php">Nous contacter</a>
    </nav>
    <a class="pill" href="index.php#reservation">Réserver</a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Menu">
        <?php include('images/icons/menu.svg'); ?>
    </button>
    <nav class="site-nav" id="primary-navigation" aria-label="Toutes les rubriques">
        <a href="index.php#top">Accueil</a>
        <a href="index.php#carte">Menu</a>
        <a href="<?php echo h($site['menu_pdf']); ?>" target="_blank" rel="noopener">Menu à télécharger ↗</a>
        <a href="index.php#adresses">Accès</a>
        <a href="index.php#adresses">Horaires d'ouverture</a>
        <a href="index.php#services">Services</a>
        <a href="contact.php">Nous contacter</a>
        <a class="site-nav__cta" href="index.php#reservation">Réserver <span aria-hidden="true">↗</span></a>
    </nav>
</header>
