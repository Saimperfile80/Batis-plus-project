<?php
/**
 * MODULE D'AUTHENTIFICATION CLIENT - BÂTI PLUS CONSTRUCTION SARL
 * Ce fichier gère la vérification des identifiants et la sécurisation des sessions.
 */

session_start();
require_once 'includes/db_connect.php'; // Connexion à la base de données via PDO

$error_msg = "";

// Gestion des redirections forcées (ex: tentative d'accès au devis sans compte)
if (isset($_GET['error']) && $_GET['error'] == 'auth_required') {
    $error_msg = "Veuillez vous connecter pour demander un devis.";
}

// TRAITEMENT DU FORMULAIRE (Méthode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // Recherche de l'utilisateur par son email (requête préparée pour la sécurité)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification de l'existence et du hachage du mot de passe
    if ($user && password_verify($password, $user['password'])) {
        // Initialisation des variables de session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom_complet'];
        $_SESSION['user_email'] = $user['email'];
        
        header("Location: index.php"); // Redirection vers l'espace client
        exit();
    } else {
        $error_msg = "Identifiants incorrects. Veuillez réessayer.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Sécurisée | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* --- STYLE AVANCÉ TYPE GLASSMORPHISM (Inspiré de ton image) --- */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Arrière-plan dynamique avec ton image chantier2.jpg */
            background: linear-gradient(rgba(0, 31, 63, 0.7), rgba(243, 156, 18, 0.5)), 
                        url('assets/img/chantier2.jpg') no-repeat center center/cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Animation de flottement du formulaire */
        @keyframes floatIn {
            from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        .login-box {
            background: rgba(255, 255, 255, 0.15); /* Transparence */
            backdrop-filter: blur(15px); /* Effet flou artistique arrière */
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 400px;
            animation: floatIn 0.8s ease-out;
            color: white;
            text-align: center;
        }

        .login-box h2 { margin-bottom: 10px; font-size: 2rem; color: #fff; }
        .login-box p { margin-bottom: 30px; color: #e0e0e0; font-size: 0.9rem; }

        /* Champs de saisie stylisés */
        .input-group { position: relative; margin-bottom: 25px; text-align: left; }
        .input-group i { position: absolute; left: 15px; top: 40px; color: #f39c12; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: bold; font-size: 0.85rem; }
        
        .input-group input {
            width: 100%;
            padding: 12px 12px 12px 40px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 10px;
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .input-group input:focus { box-shadow: 0 0 10px #f39c12; }

        /* Bouton dynamique */
        .btn-auth {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: #f39c12;
            color: #fff;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
        }

        .btn-auth:hover { background: #e67e22; transform: translateY(-3px); }

        .alert-error {
            background: rgba(231, 76, 60, 0.8);
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        .back-link { display: block; margin-top: 20px; color: #fff; text-decoration: none; font-size: 0.8rem; opacity: 0.8; }
        .back-link:hover { opacity: 1; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-box">
        <div style="margin-bottom: 20px;">
            <i class="fa-solid fa-helmet-safety" style="font-size: 3rem; color: #f39c12;"></i>
        </div>
        <h2>BÂTI PLUS</h2>
        <p>Expertise et Solidité Garantie</p>

        <?php if($error_msg): ?>
            <div class="alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= $error_msg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Professionnel</label>
                <i class="fa-solid fa-envelope"></i>
                <input type="email" name="email" placeholder="exemple@gmail.com" required>
            </div>
            
            <div class="input-group">
                <label>Mot de passe</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-auth">Ouvrir ma session</button>

            <p style="margin-top: 25px;">
                Nouveau partenaire ? <a href="register.php" style="color:#f39c12; font-weight:bold; text-decoration:none;">Créer un compte</a>
            </p>
        </form>

        <a href="index.php" class="back-link">← Retour au site principal</a>
    </div>

    <script src="assets/js/animations.js"></script>
</body>
</html>