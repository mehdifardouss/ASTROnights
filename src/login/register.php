<?php
session_start();

require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $motdepasse = $_POST['mot_de_passe'];
    $confirmermdps = $_POST['confirmation'];

    if ($confirmermdps != $motdepasse) {
        $_SESSION['error_flash'] = 'Les mots de passe ne correspondent pas !';
        echo "erroe";
        header("Location: register.php");
        exit();
    }
    $pdo->beginTransaction();
    try {
        
        $email_query = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $email_query->execute(['email' => $email]);
        if ($email_query->rowCount() > 0) {
            $_SESSION['error_flash'] = 'Tu as deja un compte cree par cet email !';
            header("Location: login.php");
            exit();
        }
        $reservation_query = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :motdepasse)";
        $statm = $pdo->prepare($reservation_query);
        $statm->execute([
            "nom" => $nom,
            "email" => $email,
            "motdepasse" => $motdepasse
        ]);
        $pdo->commit();
        $_SESSION['succes_flash'] = 'Votre creation est faite avec succes !';

        header("Location: login.php");
        exit();

    } catch (PDOException $e) {
         $pdo->rollback();
        echo "Connection failed: " . $e->getMessage();
    }
}
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscription | ASTRO★NIGHT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/login.css">
</head>

<body class="auth-page register-page">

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
                    REJOIGNEZ L'AVENTURE
                </div>

                <h1>
                    Votre prochaine aventure commence
                    <span>ici.</span>
                </h1>

                <p>
                    Créez votre compte et découvrez les merveilles
                    de l'univers avec notre communauté d'explorateurs.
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

                    <span class="form-label">CRÉATION DE COMPTE</span>

                    <h2>Rejoignez l'univers.</h2>

                    <p>
                        Quelques informations pour commencer
                        votre aventure astronomique.
                    </p>

                </div>

                <form action="#" method="POST">

                    <div class="input-group">

                        <label for="nom">Nom complet</label>

                        <input
                            type="text"
                            id="nom"
                            name="nom"
                            placeholder="Votre nom complet"
                            required
                        >

                    </div>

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

                        <label for="mot_de_passe">Mot de passe</label>

                        <input
                            type="password"
                            id="mot_de_passe"
                            name="mot_de_passe"
                            placeholder="Minimum 8 caractères"
                            minlength="8"
                            required
                        >

                    </div>

                    <div class="input-group">

                        <label for="confirmation">Confirmer le mot de passe</label>

                        <input
                            type="password"
                            id="confirmation"
                            name="confirmation"
                            placeholder="Confirmez votre mot de passe"
                            minlength="8"
                            required
                        >

                    </div>

                    <button type="submit" class="login-button">
                        Créer mon compte
                        <span>→</span>
                    </button>

                </form>

                <div class="signup-link">

                    <p>
                        Vous avez déjà un compte ?
                        <a href="login.php">Se connecter</a>
                    </p>

                </div>

                <div class="security-note">
                    <span>✧</span>
                    Rejoignez la communauté ASTRO★NIGHT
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
