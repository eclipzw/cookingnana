<?php
require('config/settings.php');


$products = [
    ['photo' => 'entremets', 'title' => 'Nos Entremets', 'alt' => 'Gâteau rose décoré de fleurs'],
    ['photo' => 'bagels', 'title' => 'Bagel saumon', 'alt' => 'Bagel au saumon'],
    ['photo' => 'pancakes', 'title' => 'Pancakes Nutella', 'alt' => 'Pile de pancakes'],
    ['photo' => 'brioche', 'title' => 'Brioche perdue Nutella', 'alt' => 'Brioche perdue'],
    ['photo' => 'bruschettas', 'title' => 'Bruschetta chèvre miel', 'alt' => 'Bruschettas'],
];


?><!DOCTYPE html>
<html lang="fr">
<?php include('partials/head.php'); ?>
<body id="top">
    <?php include('partials/menu.php'); ?>

    <main>
        <section class="hero" id="accueil">
            <div class="hero__copy">
                <h1>Salon de thé <em>&amp; brunch</em></h1>
                <p class="hero-lead">Un salon de thé à Villiers-sur-Marne où tout est fait sur place : pâtisseries, plats du midi et brunch le week-end, avec des produits frais. <strong>Ouvert tous les jours, de 10h à 20h.</strong></p>
                <div class="actions">
                    <a class="button" href="<?php echo h($site['menu_pdf']); ?>" download="Carte-Cooking-Nana.pdf">Découvrir la carte <span aria-hidden="true">↓</span></a>
                    <a class="button button-ghost" href="#adresses">Venir nous voir</a>
                </div>
            </div>
        </section>

        <section class="collection" id="carte">
            <div class="section-head">
                <h2>À la <em>carte</em></h2>
                <p>Du salé, du sucré, tout est préparé en cuisine.</p>
            </div>
            <div class="carousel arrows">
                <button type="button" aria-label="Produits précédents">
                    <?php include('images/icons/fleche-gauche.svg'); ?>
                </button>
                <div class="tiles" aria-live="polite">
                    <?php foreach ($products as $product) { ?>
                        <a href="<?php echo h($site['menu_pdf']); ?>" target="_blank" rel="noopener">
                            <span class="tile-media"><img src="images/libre/<?php echo $product['photo']; ?>.jpg" alt="<?php echo h($product['alt']); ?>" loading="lazy"></span>
                            <div class="tile-body"><h3><?php echo h($product['title']); ?></h3><span class="tile-more" aria-hidden="true"><span>→</span></span></div>
                        </a>
                    <?php } ?>
                </div>
                <button type="button" aria-label="Produits suivants">
                    <?php include('images/icons/fleche-droite.svg'); ?>
                </button>
            </div>
            <div class="collection-foot">
                <a class="button button-ghost" href="<?php echo h($site['menu_pdf']); ?>" target="_blank" rel="noopener">Feuilleter toute la carte ↗</a>
            </div>
        </section>

        <div class="stories">
            <section class="story" id="maison">
                <figure class="story-media story-media--peach"><img src="images/libre/salon.jpg" alt="Salle lumineuse d’un salon de thé" loading="lazy"></figure>
                <div class="story-copy">
                    <h2 class="one-line">Chez <em>nous</em></h2>
                    <p>Cooking Nana, c’est un endroit où l’on prend son temps : un thé, une part de gâteau, une conversation qui dure. Les pâtisseries et les plats sont faits ici, pour le déjeuner comme pour le goûter.</p>
                    <p>Le salon se trouve au 5 rue des Écoles, à Villiers-sur-Marne.</p>
                </div>
            </section>

            <section class="story story--reverse">
                <figure class="story-media story-media--rose"><img src="images/libre/brunch.jpg" alt="Table de brunch garnie vue du dessus" loading="lazy"></figure>
                <div class="story-copy">
                    <h2 id="brunch">Le brunch <em>du week-end</em></h2>
                    <p>Le samedi et le dimanche, on sert le brunch : pancakes, brioche perdue, bagels, du salé et du sucré. De quoi se régaler en famille ou entre amis.</p>
                </div>
            </section>

            <section class="story" id="evenements">
                <figure class="story-media story-media--sage"><img src="images/libre/evenements.jpg" alt="Table de goûter décorée de fleurs roses" loading="lazy"></figure>
                <div class="story-copy">
                    <h2>Vos <em>événements</em></h2>
                    <p>Anniversaire, baby shower, goûter entre amis : on prépare la table et les gâteaux avec vous. Écrivez-nous pour en parler.<br><a class="story-link" href="mailto:<?php echo h($site['email']); ?>?subject=Événement%20privé"><?php echo h($site['email']); ?></a></p>
                </div>
            </section>
        </div>

        <section class="reservation" id="reservation">
            <div class="reservation__intro">
                <h2><em>Réserver</em> une table</h2>
                <p>Pour le brunch du week-end ou une table en semaine, envoyez-nous votre demande. On vous répond rapidement pour la confirmer.</p>
                <a class="button" href="tel:<?php echo h($site['phone_uri']); ?>">
                    <span aria-hidden="true">↗</span> <?php echo h($site['phone_display']); ?>
                </a>
            </div>
            <form class="reservation-form" id="reservation-form" action="reservation.php" method="post" data-recipient="<?php echo h($site['email']); ?>">
                <div class="visually-hidden" aria-hidden="true"><label for="website">Ne pas remplir</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
                <label class="visually-hidden" for="name">Votre nom</label>
                <input id="name" name="name" type="text" autocomplete="name" placeholder="Votre nom" required>

                <label class="visually-hidden" for="email">Votre adresse e-mail</label>
                <input id="email" name="email" type="email" autocomplete="email" placeholder="Votre e-mail" required>

                <div class="form-row">
                    <div>
                        <label for="reservation-type">Vous venez pour</label>
                        <select id="reservation-type" name="reservation_type" required>
                            <option value="table">Le salon de thé</option>
                            <option value="brunch">Le brunch du week-end</option>
                        </select>
                    </div>
                    <div>
                        <label for="guests">Combien serez-vous ?</label>
                        <input id="guests" name="guests" type="number" min="1" max="20" value="2" required>
                    </div>
                </div>

                <input type="hidden" name="location" value="<?php echo h($site['locations'][0]['name']); ?>">
                <label for="date">Quel jour ?</label>
                <input id="date" name="date" type="date" required>

                <button class="button" type="submit">Envoyer ma demande</button>
                <p class="form-status" id="form-status" role="status" aria-live="polite"></p>
            </form>
        </section>

        <div class="zone">
        <section class="amenities" id="services" aria-labelledby="services-title">
            <div class="amenities__grid">
                <div class="amenities__intro">
                    <h2 id="services-title">Sur <em>place</em></h2>
                    <p>Pour être bien installé, été comme hiver.</p>
                </div>
                <ul class="amenities__list">
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/climatisation.svg'); ?></span>
                        Climatisation
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/livraison.svg'); ?></span>
                        Livraison
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/terrasse.svg'); ?></span>
                        Terrasse
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/evenements.svg'); ?></span>
                        Événements privés
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/a-emporter.svg'); ?></span>
                        À emporter
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/terrasse-chauffee.svg'); ?></span>
                        Terrasse chauffée
                    </li>
                    <li class="amenity">
                        <span class="amenity-icon" aria-hidden="true"><?php include('images/icons/wifi.svg'); ?></span>
                        Wi-Fi gratuit
                    </li>
                </ul>
                <figure class="amenities__photo"><img src="images/ambiance-the.jpg" alt="" loading="lazy"></figure>
            </div>
        </section>

        <section class="locations" id="adresses">
            <div class="section-head">
                <h2>Venez nous <em>voir</em></h2>
                <p>À Villiers-sur-Marne, ouvert tous les jours.</p>
            </div>
            <div class="location-grid">
                <?php foreach ($site['locations'] as $n => $location) { ?>
                    <article class="location-card location-card--<?php echo $n % 2 ? 'peach' : 'rose'; ?>">
                        <span class="location-pin" aria-hidden="true"><?php include('images/icons/localisation.svg'); ?></span>
                        <h3><?php echo h($location['name']); ?></h3>
                        <?php if ($location['address']) { ?><p>5 rue des Écoles, 94350</p><?php } ?>
                        <?php if ($location['map_url']) { ?>
                            <p class="location-hours">Ouvert tous les jours<br>de 10h à 20h</p>
                            <a class="button button-ghost" href="<?php echo h($location['map_url']); ?>" target="_blank" rel="noopener noreferrer">Trouver le chemin <span aria-hidden="true">↗</span></a>
                        <?php } else { ?>
                            <a class="button button-ghost" href="tel:<?php echo h($site['phone_uri']); ?>">Nous contacter par téléphone <span aria-hidden="true">↗</span></a>
                        <?php } ?>
                    </article>
                <?php } ?>
            </div>
        </section>
        </div>
    </main>

    <?php include('partials/footer.php'); ?>
</body>
</html>
