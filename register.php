<?php
/**
 * MODULE D'ENREGISTREMENT DES UTILISATEURS - BÂTI PLUS CONSTRUCTION SARL
 * Ce fichier gère l'intégration de nouveaux clients dans la base de données.
 * Conformément au point III.5.2 (Plan d'adressage et de nommage).
 */

require_once 'includes/db_connect.php'; // Initialisation de la couche d'accès aux données

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. COLLECTE ET SÉCURISATION DES ENTRÉES (III.2.3 : Sécurité)
    $nom = htmlspecialchars($_POST['nom']); // Protection contre les failles XSS
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL); // Nettoyage de l'adresse email
    
    // 2. CRYPTOGRAPHIE (III.2.3 : Protection des données sensibles)
    // Utilisation de l'algorithme BCRYPT pour le hachage sécurisé du mot de passe
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tel = htmlspecialchars($_POST['tel']);

    try {
        // 3. PERSISTENCE DES DONNÉES (III.5.2)
        // Utilisation de requêtes préparées pour prévenir les injections SQL
        $stmt = $pdo->prepare("INSERT INTO users (nom_complet, email, password, telephone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $pass, $tel]);
        
        // Redirection vers l'authentification en cas de succès
        header("Location: login.php?msg=success");
        exit();
    } catch (PDOException $e) {
        // Gestion de l'unicité de l'identifiant (Email)
        $error = "Cette adresse email est déjà associée à un compte partenaire.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Partenaire | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* --- DESIGN HARMONISÉ (III.6.3 : Ergonomie de l'interface) --- */
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 31, 63, 0.75), rgba(243, 156, 18, 0.55)), 
                        url('assets/img/chantier2.jpg') no-repeat center center/cover;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        @keyframes slideRightFade {
            from { opacity: 0; transform: translateX(-40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .register-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 550px;
            animation: slideRightFade 0.8s ease-out;
            color: white;
        }

        .register-box h2 { text-align: center; font-size: 1.8rem; margin-bottom: 10px; color: #fff; }
        .register-box p.subtitle { text-align: center; margin-bottom: 30px; font-size: 0.9rem; color: #f39c12; font-weight: bold; }

        /* Organisation du formulaire en deux colonnes pour la clarté */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 480px) { .form-grid { grid-template-columns: 1fr; } }

        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; margin-bottom: 8px; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        
        .input-field {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1rem;
            color: #333;
            transition: 0.3s;
        }

        .input-field:focus { box-shadow: 0 0 12px #f39c12; outline: none; }

        .btn-register {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            background: #f39c12;
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 6px 20px rgba(243, 156, 18, 0.3);
        }

        .btn-register:hover { background: #e67e22; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(243, 156, 18, 0.5); }

        .error-msg {
            background: rgba(231, 76, 60, 0.9);
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.85rem;
        }

        .login-link { text-align: center; margin-top: 25px; font-size: 0.9rem; }
        .login-link a { color: #f39c12; text-decoration: none; font-weight: bold; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="register-box">
        <div style="text-align:center; margin-bottom:15px;">
            <i class="fa-solid fa-user-plus" style="font-size: 2.5rem; color: #f39c12;"></i>
        </div>
        <h2>REJOINDRE BÂTI PLUS</h2>
        <p class="subtitle">Créez votre espace partenaire en quelques secondes</p>

        <?php if($error): ?>
            <div class="error-msg"><i class="fa-solid fa-circle-xmark"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="input-group">
                    <label><i class="fa-solid fa-id-card"></i> Nom Complet</label>
                    <input type="text" name="nom" class="input-field" placeholder="ex: Jean Mukendi" required>
                </div>
                <div class="input-group">
                    <label><i class="fa-solid fa-phone"></i> Téléphone</label>
                    <input type="text" name="tel" class="input-field" placeholder="ex: +243..." required>
                </div>
            </div>

            <div class="input-group">
                <label><i class="fa-solid fa-envelope"></i> Email Professionnel</label>
                <input type="email" name="email" class="input-field" placeholder="votre@email.com" required>
            </div>

            <div class="input-group" style="margin-bottom: 30px;">
                <label><i class="fa-solid fa-lock"></i> Mot de passe sécurisé</label>
                <input type="password" name="password" class="input-field" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-register">CRÉER MON COMPTE</button>
        </form>

        <p class="login-link">
            Déjà inscrit ? <a href="login.php">Connectez-vous ici</a>
        </p>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="index.php" style="color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.8rem;">← Retour à l'accueil</a>
        </div>
    </div>

</body>
</html>