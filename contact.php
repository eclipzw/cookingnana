<?php
require('config/settings.php');


?><!DOCTYPE html>
<html lang="fr">
<?php include('partials/head.php'); ?>
<body id="top" class="contact-body">
    <?php include('partials/menu.php'); ?>

    <main class="contact-page">
        <section class="contact-hero">
            <figure class="contact-hero__photo" aria-hidden="true">
                <img src="images/libre/salon.jpg" alt="">
            </figure>
            <div class="contact-hero__copy">
                <h1>Nous <em>contacter</em></h1>
                <p>Une question, une commande de gâteau, un événement à organiser ? Appelez-nous ou écrivez-nous, on vous répond rapidement.</p>
            </div>
        </section>

        <section class="contact-info-cards" aria-label="Coordonnées Cooking Nana">
            <article class="contact-info-card contact-info-card--phone">
                <span class="contact-info-card__icon" aria-hidden="true">
                    <?php include('images/icons/telephone.svg'); ?>
                </span>
                <div>
                    <h2>Par téléphone</h2>
                    <ul>
                        <?php foreach ($site['phones'] as $phone) { ?>
                            <li><a href="tel:<?php echo h($phone['uri']); ?>"><?php echo h($phone['display']); ?></a></li>
                        <?php } ?>
                    </ul>
                </div>
            </article>
            <article class="contact-info-card contact-info-card--email">
                <span class="contact-info-card__icon" aria-hidden="true">
                    <?php include('images/icons/email.svg'); ?>
                </span>
                <div>
                    <h2>Par e-mail</h2>
                    <ul>
                        <li><a href="mailto:<?php echo h($site['email']); ?>"><?php echo h($site['email']); ?></a></li>
                    </ul>
                </div>
            </article>
            <article class="contact-info-card contact-info-card--address">
                <span class="contact-info-card__icon" aria-hidden="true">
                    <?php include('images/icons/adresse.svg'); ?>
                </span>
                <div>
                    <h2>Notre salon</h2>
                    <ul>
                        <li><a href="#contact-locations">5 rue des Écoles</a></li>
                        <li>94350 Villiers-sur-Marne</li>
                    </ul>
                </div>
            </article>
        </section>

        <section class="contact-details">
            <div class="contact-details__column">
                <article class="contact-hours">
                    <h2>Nos <em>horaires</em></h2>
                    <strong>Tous les jours de la semaine</strong>
                    <span>de 10h à 20h</span>
                </article>

                <article class="contact-place" id="contact-locations">
                    <div class="contact-place__copy">
                        <h2>Nous <em>trouver</em></h2>
                        <?php foreach ($site['locations'] as $location) { ?>
                            <div class="contact-place__address">
                                <strong><?php echo h($location['name']); ?></strong>
                                <?php if ($location['address']) { ?>
                                    <span>5 rue des Écoles, 94350</span>
                                    <?php if ($location['map_url']) { ?>
                                        <a href="<?php echo h($location['map_url']); ?>" target="_blank" rel="noopener noreferrer">Trouver le chemin <span aria-hidden="true">↗</span></a>
                                    <?php } ?>
                                <?php } else { ?>
                                    <span>Contactez-nous pour préparer votre visite.</span>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                    <iframe
                        class="contact-place__map"
                        src="https://maps.google.com/maps?q=5%20rue%20des%20Ecoles%2094350%20Villiers-sur-Marne&output=embed"
                        title="Carte du salon Cooking Nana à Villiers-sur-Marne"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </article>
            </div>

            <section class="contact-form-panel">
                <h2>Écrivez-<em>nous</em></h2>
                <form class="contact-form" id="contact-form" data-recipient="<?php echo h($site['email']); ?>">
                    <label class="visually-hidden" for="contact-email">Votre adresse e-mail</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" placeholder="Votre e-mail" required>

                    <label class="visually-hidden" for="contact-name">Votre nom</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" placeholder="Votre nom" required>

                    <label for="contact-subject">Objet</label>
                    <input id="contact-subject" name="subject" type="text" placeholder="Votre demande" required>

                    <label for="contact-message">Votre message</label>
                    <textarea id="contact-message" name="message" rows="5" placeholder="Votre message…" required></textarea>

                    <button class="button" type="submit">Envoyer le message <span aria-hidden="true">↗</span></button>
                    <p class="form-note">Votre application e-mail s’ouvrira pour transmettre votre demande.</p>
                    <p class="contact-form__status" id="contact-form-status" role="status" aria-live="polite"></p>
                </form>
            </section>
        </section>
    </main>

    <?php include('partials/footer.php'); ?>
</body>
</html>
