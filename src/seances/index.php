
<?php
echo'hello world'
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ASTRO★NIGHT - Une expérience astronomique inoubliable sous les étoiles.">
    <title>ASTRO★NIGHT — Explorez l'infini</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">
        <a href="#accueil" class="logo">ASTRO<span>★</span>NIGHT</a>

        <nav class="nav-links">
            <a href="#accueil">Accueil</a>
            <a href="#experience">Expérience</a>
            <a href="#seances">Séances</a>
            <a href="#galerie">Galerie</a>
            <a href="#apropos">À propos</a>
        </nav>

        <a href="#reservation" class="nav-button">Réserver une séance <span>↗</span></a>
    </header>

    <main>

        <!-- HERO -->
        <section class="hero" id="accueil">
            <div class="hero-background"></div>
            <div class="hero-overlay"></div>

            <div class="hero-content">
                <p class="eyebrow"><span></span> OBSERVATION ASTRONOMIQUE · MAROC</p>

                <h1>
                    Le ciel n'a jamais<br>
                    été aussi <em>proche.</em>
                </h1>

                <p class="hero-description">
                    Échappez au quotidien et découvrez la magie de l'univers
                    lors d'une expérience astronomique exceptionnelle.
                </p>

                <div class="hero-actions">
                    <a href="#reservation" class="button button-gold">Réserver maintenant <span>↗</span></a>
                    <a href="#experience" class="text-link">Découvrir l'expérience <span>↓</span></a>
                </div>

                <div class="hero-bottom">
                    <div>
                        <strong>01 — 04</strong>
                        <span>Une expérience hors du commun</span>
                    </div>
                    <div class="scroll-indicator">
                        <span>SCROLL POUR EXPLORER</span>
                        <span class="scroll-line"></span>
                    </div>
                </div>
            </div>

            <div class="hero-side-text">EXPLORE THE UNIVERSE · ASTRO★NIGHT</div>
        </section>

        <!-- INTRODUCTION -->
        <section class="intro section-padding" id="experience">
            <div class="intro-top">
                <p class="section-label">01 / L'EXPÉRIENCE</p>
                <p class="intro-small">PLUS QU'UNE OBSERVATION.<br>UN VOYAGE DANS L'INFINI.</p>
            </div>

            <div class="intro-grid">
                <h2>
                    Prenez le temps<br>
                    de regarder<br>
                    <em>plus loin.</em>
                </h2>

                <div class="intro-text">
                    <p>
                        ASTRO★NIGHT vous invite à vivre une expérience
                        unique au cœur de la nuit. Découvrez les merveilles
                        du ciel à travers des instruments d'observation
                        et accompagnez-vous de passionnés d'astronomie.
                    </p>
                    <a href="#apropos" class="text-link">Notre histoire <span>↗</span></a>
                </div>
            </div>

            <div class="intro-image">
                <img src="../assets/images/experience-night.jpg" alt="Expérience d'observation astronomique">
                <div class="image-caption">
                    <span>UNE NUIT SOUS LES ÉTOILES</span>
                    <span>ASTRO★NIGHT — MAROC</span>
                </div>
            </div>
        </section>

        <!-- SEANCES -->
        <section class="sessions section-padding" id="seances">
            <div class="section-heading">
                <div>
                    <p class="section-label">02 / PROGRAMME</p>
                    <h2>Choisissez votre <em>voyage.</em></h2>
                </div>
                <p class="heading-description">
                    Chaque séance est une nouvelle occasion
                    de découvrir les secrets de notre univers.
                </p>
            </div>

            <div class="session-grid">

                <article class="session-card">
                    <div class="session-image">
                        <img src="../assets/images/gallery-moon.jpg" alt="Observation de la lune">
                        <span class="session-number">01</span>
                    </div>
                    <div class="session-info">
                        <div class="session-category">OBSERVATION PLANÉTAIRE</div>
                        <h3>À la découverte de la Lune</h3>
                        <p>Explorez les cratères et les reliefs de notre satellite naturel.</p>
                        <div class="session-meta">
                            <span>Durée : 60 min</span>
                            <span>À partir de 80 DH</span>
                        </div>
                        <a href="#reservation" class="session-link">Découvrir la séance <span>↗</span></a>
                    </div>
                </article>

                <article class="session-card">
                    <div class="session-image">
                        <img src="../assets/images/gallery-galaxy.jpg" alt="Observation des galaxies">
                        <span class="session-number">02</span>
                    </div>
                    <div class="session-info">
                        <div class="session-category">ESPACE PROFOND</div>
                        <h3>Voyage dans les galaxies</h3>
                        <p>Partez à la découverte des nébuleuses et des galaxies lointaines.</p>
                        <div class="session-meta">
                            <span>Durée : 90 min</span>
                            <span>À partir de 120 DH</span>
                        </div>
                        <a href="#reservation" class="session-link">Découvrir la séance <span>↗</span></a>
                    </div>
                </article>

                <article class="session-card">
                    <div class="session-image">
                        <img src="../assets/images/gallery-telescope.jpg" alt="Observation au télescope">
                        <span class="session-number">03</span>
                    </div>
                    <div class="session-info">
                        <div class="session-category">INITIATION ASTRONOMIQUE</div>
                        <h3>Les secrets du cosmos</h3>
                        <p>Apprenez à utiliser un télescope et à reconnaître les constellations.</p>
                        <div class="session-meta">
                            <span>Durée : 75 min</span>
                            <span>À partir de 100 DH</span>
                        </div>
                        <a href="#reservation" class="session-link">Découvrir la séance <span>↗</span></a>
                    </div>
                </article>

            </div>
        </section>

        <!-- ABOUT -->
        <section class="about section-padding" id="apropos">
            <div class="about-image">
                <img src="../assets/images/about-observatory.jpg" alt="Observatoire astronomique">
                <div class="about-image-label">UN UNIVERS À EXPLORER</div>
            </div>

            <div class="about-content">
                <p class="section-label">03 / À PROPOS</p>
                <h2>La curiosité est le début de <em>l'infini.</em></h2>

                <p>
                    ASTRO★NIGHT est un espace dédié à la découverte
                    de l'astronomie et à la contemplation du ciel nocturne.
                </p>

                <p>
                    Notre objectif est de rendre l'observation astronomique
                    accessible à tous, dans une atmosphère immersive,
                    conviviale et inspirante.
                </p>

                <a href="#reservation" class="button button-outline">Vivre l'expérience <span>↗</span></a>

                <div class="about-stat">
                    <div>
                        <strong>∞</strong>
                        <span>À explorer</span>
                    </div>
                    <div>
                        <strong>01</strong>
                        <span>Univers à découvrir</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- GALERIE -->
        <section class="gallery section-padding" id="galerie">
            <div class="section-heading">
                <div>
                    <p class="section-label">04 / GALERIE</p>
                    <h2>Fragments de <em>l'univers.</em></h2>
                </div>
                <p class="heading-description">
                    Quelques instants capturés au cœur de l'immensité.
                </p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-item gallery-large">
                    <img src="../assets/images/gallery-milkyway.jpg" alt="Voie lactée">
                    <span>01 — LA VOIE LACTÉE</span>
                </div>

                <div class="gallery-item">
                    <img src="../assets/images/gallery-observatory.jpg" alt="Observatoire">
                    <span>02 — OBSERVATOIRE</span>
                </div>

                <div class="gallery-item">
                    <img src="../assets/images/gallery-moon.jpg" alt="La lune">
                    <span>03 — LA LUNE</span>
                </div>

                <div class="gallery-item">
                    <img src="../assets/images/gallery-galaxy.jpg" alt="Galaxie">
                    <span>04 — GALAXIES</span>
                </div>

                <div class="gallery-item">
                    <img src="../assets/images/gallery-telescope.jpg" alt="Télescope">
                    <span>05 — OBSERVATION</span>
                </div>
            </div>
        </section>

        <!-- RESERVATION -->
        <section class="reservation section-padding" id="reservation">
            <div class="reservation-heading">
                <p class="section-label">05 / RÉSERVATION</p>
                <h2>Votre prochaine nuit commence <em>ici.</em></h2>
                <p>Choisissez votre séance et préparez-vous à explorer l'univers.</p>
            </div>

            <div class="reservation-container">
                <div class="reservation-info">
                    <span class="reservation-symbol">✳</span>
                    <h3>Une expérience<br>qui vous attend.</h3>
                    <p>
                        Réservez votre place pour une soirée d'observation
                        et vivez un moment inoubliable sous les étoiles.
                    </p>

                    <div class="reservation-note">
                        <span>INFORMATION</span>
                        <p>Les places sont limitées selon la capacité de chaque séance.</p>
                    </div>
                </div>

                <form class="reservation-form" action="#" method="get">
                    <div class="form-title">
                        <span>FORMULAIRE DE RÉSERVATION</span>
                        <span>01 — 04</span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="fullname">Nom complet</label>
                            <input type="text" id="fullname" name="fullname" placeholder="Votre nom" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" id="email" name="email" placeholder="nom@exemple.com" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="+212 6..." required>
                        </div>

                        <div class="form-group">
                            <label for="participants">Participants</label>
                            <select id="participants" name="participants" required>
                                <option value="">Choisir</option>
                                <option value="1">1 personne</option>
                                <option value="2">2 personnes</option>
                                <option value="3">3 personnes</option>
                                <option value="4">4 personnes</option>
                                <option value="5">5 personnes</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="session">Séance souhaitée</label>
                            <select id="session" name="session" required>
                                <option value="">Sélectionner une séance</option>
                                <option value="lune">À la découverte de la Lune</option>
                                <option value="galaxies">Voyage dans les galaxies</option>
                                <option value="cosmos">Les secrets du cosmos</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date">Date souhaitée</label>
                            <input type="date" id="date" name="date" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message supplémentaire</label>
                        <textarea id="message" name="message" rows="3" placeholder="Une demande particulière ?"></textarea>
                    </div>

                    <button type="submit" class="button button-gold submit-button">
                        Envoyer ma demande <span>↗</span>
                    </button>

                    <p class="form-disclaimer">
                        Cette interface est une maquette HTML. L'envoi réel
                        des réservations nécessite une connexion au backend.
                    </p>
                </form>
            </div>
        </section>

        <!-- CONTACT -->
        <section class="contact section-padding" id="contact">
            <p class="section-label">06 / CONTACT</p>
            <h2>Le ciel nous <em>rapproche.</em></h2>
            <p>Une question ? Envie d'en savoir plus ? Échangeons ensemble.</p>

            <a href="mailto:contact@astronight.ma" class="contact-email">
                contact@astronight.ma <span>↗</span>
            </a>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-top">
            <a href="#accueil" class="logo">ASTRO<span>★</span>NIGHT</a>
            <p>Regardez plus loin. Rêvez plus grand.</p>
            <a href="#accueil" class="back-top">RETOUR EN HAUT ↑</a>
        </div>

        <div class="footer-bottom">
            <span>© 2026 ASTRO★NIGHT — TOUS DROITS RÉSERVÉS</span>
            <span>UNE EXPÉRIENCE SOUS LES ÉTOILES</span>
        </div>
    </footer>

</body>
</html>