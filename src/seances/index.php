
<?php
// Interface AstroNight - version visuelle sans JavaScript ni base de données
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez les soirées astronomiques AstroNight et réservez votre séance d'observation.">
    <title>AstroNight | Explorez l'univers</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <a href="#accueil" class="logo">
            <span class="logo-icon">✦</span>
            ASTRO<span>NIGHT</span>
        </a>

        <nav class="navigation">
            <a href="#accueil">Accueil</a>
            <a href="#seances">Nos séances</a>
            <a href="#reservation">Réservation</a>
            <a href="#apropos">À propos</a>
        </nav>

        <a href="#panier" class="cart-button">
            <span>♧</span>
            Mon panier
            <span class="cart-count">0</span>
        </a>
    </header>

    <main>

        <!-- HERO -->
        <section class="hero" id="accueil">

            <video class="hero-video" autoplay muted loop playsinline>
                <source src="../assets/video/hero.mp4" type="video/mp4">
            </video>

            <div class="hero-overlay"></div>

            <div class="hero-content">
                <span class="eyebrow">
                    <span class="status-dot"></span>
                    OBSERVATOIRE ASTRONOMIQUE
                </span>

                <h1>
                    Explorez l'univers.<br>
                    <span>Vivez l'infini.</span>
                </h1>

                <p>
                    Découvrez les merveilles du ciel nocturne à travers
                    des soirées d'observation uniques, accompagnées
                    par nos passionnés d'astronomie.
                </p>

                <div class="hero-actions">
                    <a href="#seances" class="btn btn-primary">
                        Découvrir les séances <span>↗</span>
                    </a>

                    <a href="#apropos" class="btn btn-outline">
                        Notre observatoire
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <strong>+15</strong>
                        <span>Années d'expérience</span>
                    </div>

                    <div>
                        <strong>+1200</strong>
                        <span>Passionnés accueillis</span>
                    </div>

                    <div>
                        <strong>100%</strong>
                        <span>Passion astronomique</span>
                    </div>
                </div>
            </div>

            <div class="hero-bottom">
                <span>OBSERVEZ AU-DELÀ DES LIMITES</span>
                <span>SCROLL POUR EXPLORER ↓</span>
            </div>
        </section>

        <!-- INTRODUCTION -->
        <section class="intro section-padding" id="apropos">
            <div class="section-label">01 / NOTRE UNIVERS</div>

            <div class="intro-content">
                <h2>
                    Le ciel n'est pas<br>
                    une limite, c'est <span>un début.</span>
                </h2>

                <p>
                    AstroNight vous invite à découvrir l'astronomie
                    autrement. Que vous soyez débutant ou passionné,
                    nos séances vous permettent d'explorer les étoiles,
                    les planètes et les mystères de l'univers.
                </p>
            </div>
        </section>

        <!-- SEANCES -->
        <section class="sessions section-padding" id="seances">

            <div class="section-heading">
                <div>
                    <div class="section-label">02 / PROGRAMME ASTRONOMIQUE</div>
                    <h2>Nos prochaines <span>séances</span></h2>
                    <p>Choisissez votre prochaine aventure parmi nos expériences astronomiques.</p>
                </div>

                <span class="availability">
                    <span class="status-dot"></span>
                    PROGRAMME DISPONIBLE
                </span>
            </div>

            <div class="sessions-grid">

                <!-- SEANCE 1 -->
                <article class="session-card">
                    <div class="session-image moon-image">
                        <span class="session-category">OBSERVATION</span>
                        <span class="session-number">01</span>
                    </div>

                    <div class="session-content">
                        <div class="session-meta">
                            <span>10 JANVIER 2027</span>
                            <span>20:00 — 22:00</span>
                        </div>

                        <h3>Découverte de la Lune</h3>

                        <p>
                            Observez les cratères lunaires et découvrez
                            les reliefs de notre satellite naturel grâce
                            à nos télescopes.
                        </p>

                        <div class="session-info">
                            <span>◷ 2 heures</span>
                            <span>✦ Débutant</span>
                            <span>♙ Dès 6 ans</span>
                        </div>

                        <details class="session-details">
                            <summary>Voir les détails <span>＋</span></summary>

                            <div class="details-content">
                                <p><strong>Au programme :</strong></p>
                                <ul>
                                    <li>Présentation de la Lune.</li>
                                    <li>Observation des cratères.</li>
                                    <li>Initiation à l'utilisation du télescope.</li>
                                </ul>
                                <p><strong>Matériel :</strong> Télescopes fournis par l'observatoire.</p>
                                <p><strong>Places disponibles :</strong> 20 participants maximum.</p>
                            </div>
                        </details>

                        <div class="session-footer">
                            <div class="price">
                                <strong>50 DH</strong>
                                <span>/ personne</span>
                            </div>

                            <a href="#reservation" class="btn btn-small">Réserver ↗</a>
                        </div>
                    </div>
                </article>

                <!-- SEANCE 2 -->
                <article class="session-card">
                    <div class="session-image jupiter-image">
                        <span class="session-category">INITIATION</span>
                        <span class="session-number">02</span>
                    </div>

                    <div class="session-content">
                        <div class="session-meta">
                            <span>17 JANVIER 2027</span>
                            <span>21:00 — 23:00</span>
                        </div>

                        <h3>Initiation à l'astrophotographie</h3>

                        <p>
                            Apprenez à photographier les planètes et
                            à capturer la beauté du ciel nocturne
                            avec un équipement adapté.
                        </p>

                        <div class="session-info">
                            <span>◷ 2 heures</span>
                            <span>✦ Intermédiaire</span>
                            <span>♙ Dès 12 ans</span>
                        </div>

                        <details class="session-details">
                            <summary>Voir les détails <span>＋</span></summary>

                            <div class="details-content">
                                <p><strong>Au programme :</strong></p>
                                <ul>
                                    <li>Présentation de l'astrophotographie.</li>
                                    <li>Réglages d'un appareil photo.</li>
                                    <li>Photographie des planètes.</li>
                                </ul>
                                <p><strong>Matériel :</strong> Appareil photo et accessoires recommandés.</p>
                                <p><strong>Places disponibles :</strong> 10 participants maximum.</p>
                            </div>
                        </details>

                        <div class="session-footer">
                            <div class="price">
                                <strong>120 DH</strong>
                                <span>/ personne</span>
                            </div>

                            <a href="#reservation" class="btn btn-small">Réserver ↗</a>
                        </div>
                    </div>
                </article>

                <!-- SEANCE 3 -->
                <article class="session-card">
                    <div class="session-image stars-image">
                        <span class="session-category">FAMILLE</span>
                        <span class="session-number">03</span>
                    </div>

                    <div class="session-content">
                        <div class="session-meta">
                            <span>24 JANVIER 2027</span>
                            <span>19:00 — 21:00</span>
                        </div>

                        <h3>Soirée enfants : les constellations</h3>

                        <p>
                            Une aventure ludique pour reconnaître
                            les constellations et apprendre à lire
                            le ciel étoilé en famille.
                        </p>

                        <div class="session-info">
                            <span>◷ 2 heures</span>
                            <span>✦ Débutant</span>
                            <span>♙ Dès 5 ans</span>
                        </div>

                        <details class="session-details">
                            <summary>Voir les détails <span>＋</span></summary>

                            <div class="details-content">
                                <p><strong>Au programme :</strong></p>
                                <ul>
                                    <li>Découverte des constellations.</li>
                                    <li>Histoires et légendes du ciel.</li>
                                    <li>Observation à l'œil nu.</li>
                                </ul>
                                <p><strong>Matériel :</strong> Cartes du ciel fournies.</p>
                                <p><strong>Places disponibles :</strong> 25 participants maximum.</p>
                            </div>
                        </details>

                        <div class="session-footer">
                            <div class="price">
                                <strong>30 DH</strong>
                                <span>/ personne</span>
                            </div>

                            <a href="#reservation" class="btn btn-small">Réserver ↗</a>
                        </div>
                    </div>
                </article>

            </div>
        </section>

        <!-- RESERVATION -->
        <section class="reservation-section section-padding" id="reservation">

            <div class="section-label">03 / VOTRE EXPÉRIENCE</div>

            <div class="reservation-layout">

                <div class="reservation-text">
                    <span class="eyebrow">RÉSERVEZ VOTRE PLACE</span>

                    <h2>
                        Votre prochaine<br>
                        aventure <span>commence ici.</span>
                    </h2>

                    <p>
                        Choisissez votre séance et préparez-vous
                        à découvrir les merveilles de l'univers.
                        Les places sont limitées.
                    </p>

                    <div class="reservation-benefits">
                        <div>✦ Encadrement par des passionnés</div>
                        <div>✦ Matériel d'observation disponible</div>
                        <div>✦ Expérience adaptée à votre niveau</div>
                    </div>
                </div>

                <form class="reservation-form" action="#" method="post">

                    <div class="form-heading">
                        <span>FORMULAIRE DE RÉSERVATION</span>
                        <span class="form-step">01 / 01</span>
                    </div>

                    <div class="form-group">
                        <label for="fullname">Nom complet</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Votre nom complet" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" id="email" name="email" placeholder="exemple@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="+212 6..." required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="session">Séance souhaitée</label>
                        <select id="session" name="session" required>
                            <option value="">Choisir une séance</option>
                            <option value="lune">Découverte de la Lune — 50 DH</option>
                            <option value="astrophoto">Astrophotographie — 120 DH</option>
                            <option value="constellations">Les constellations — 30 DH</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="participants">Participants</label>
                            <input type="number" id="participants" name="participants" min="1" max="25" value="1" required>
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

                    <button type="submit" class="btn btn-primary form-submit">
                        Envoyer ma réservation <span>↗</span>
                    </button>

                    <p class="form-note">* Ceci est une maquette visuelle. L'envoi sera configuré ultérieurement.</p>

                </form>
            </div>
        </section>

        <!-- PANIER -->
        <section class="cart-section section-padding" id="panier">

            <div class="section-label">04 / VOTRE SÉLECTION</div>

            <div class="cart-heading">
                <div>
                    <h2>Votre <span>panier</span></h2>
                    <p>Retrouvez ici les séances sélectionnées.</p>
                </div>

                <span class="cart-empty-label">0 ARTICLE</span>
            </div>

            <div class="cart-layout">

                <div class="cart-items">

                    <div class="cart-empty">
                        <div class="empty-icon">✧</div>
                        <h3>Votre panier est vide</h3>
                        <p>Découvrez nos séances et choisissez votre prochaine expérience astronomique.</p>
                        <a href="#seances" class="btn btn-outline">Explorer les séances ↗</a>
                    </div>

                </div>

                <aside class="cart-summary">
                    <h3>Récapitulatif</h3>

                    <div class="summary-line">
                        <span>Sous-total</span>
                        <strong>0 DH</strong>
                    </div>

                    <div class="summary-line">
                        <span>Frais supplémentaires</span>
                        <strong>0 DH</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <strong>0 DH</strong>
                    </div>

                    <button class="btn btn-primary checkout-button" type="button" disabled>
                        Continuer <span>→</span>
                    </button>

                    <p class="summary-note">
                        Votre sélection sera conservée lors de la mise en place du système de réservation.
                    </p>
                </aside>

            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">

        <a href="#accueil" class="logo">
            <span class="logo-icon">✦</span>
            ASTRO<span>NIGHT</span>
        </a>

        <p>Explorez l'univers, une étoile à la fois.</p>

        <div class="footer-links">
            <a href="#accueil">Accueil</a>
            <a href="#seances">Séances</a>
            <a href="#reservation">Réservation</a>
        </div>

        <span class="copyright">© 2026 ASTRO NIGHT — TOUS DROITS RÉSERVÉS</span>

    </footer>

</body>
</html>
