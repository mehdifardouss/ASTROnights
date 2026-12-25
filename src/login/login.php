<?php

require_once __DIR__ . '/../config/database.php';

if($_SERVER['REQUEST_METHODE'] === "POST"){

$
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion | ASTRO★NIGHT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body class="auth-page login-page">

    <header class="navbar">

        <a href="../index.php" class="logo">
            <span class="logo-icon">✦</span>
            ASTRO<span>★</span>NIGHT
        </a>


    </header>

    <main class="login-container">

        <section class="login-visual">

            <div class="visual-content">

                <div class="eyebrow">
                    <span class="status-dot"></span>
                    EXPLOREZ L'UNIVERS
                </div>

                <h1>
                    Le ciel n'a jamais été aussi
                    <span>proche.</span>
                </h1>

                <p>
                    Rejoignez ASTRO★NIGHT et vivez des expériences
                    astronomiques uniques sous les étoiles.
                </p>

                <div class="visual-footer">
                    <span>OBSERVATION</span>
                    <span>EXPLORATION</span>
                    <span>DÉCOUVERTE</span>
                </div>

            </div>

        </section>

        <section class="login-form-section">

            <div class="form-wrapper">

                <div class="form-heading">

                    <span class="form-label">VOTRE ESPACE PERSONNEL</span>

                    <h2>Bienvenue à nouveau.</h2>

                    <p>
                        Connectez-vous à votre compte pour retrouver
                        vos séances et vos réservations.
                    </p>

                </div>

                <form action="#" method="POST">

                    <div class="input-group">

                        <label for="email">Adresse email</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="exemple@email.com"
                            required
                        >

                    </div>

                    <div class="input-group">

                        <div class="password-label">
                            <label for="mot_de_passe">Mot de passe</label>
                            <a href="#">Mot de passe oublié ?</a>
                        </div>

                        <input
                            type="password"
                            id="mot_de_passe"
                            name="mot_de_passe"
                            placeholder="Entrez votre mot de passe"
                            required
                        >

                    </div>

                    <div class="remember">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                        >

                        <label for="remember">Se souvenir de moi</label>

                    </div>

                    <button type="submit" class="login-button">
                        Se connecter
                        <span>→</span>
                    </button>

                </form>

                <div class="signup-link">

                    <p>
                        Vous n'avez pas encore de compte ?
                        <a href="register.php">Créer un compte</a>
                    </p>

                </div>

                <div class="security-note">
                    <span>✧</span>
                    Votre espace personnel ASTRO★NIGHT
                </div>

            </div>

        </section>

    </main>

    <footer class="footer">

        <span>© 2026 ASTRO★NIGHT</span>

        <span>EXPLOREZ AU-DELÀ DES ÉTOILES</span>

    </footer>

</body>
</html>
