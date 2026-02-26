<?php
/**
 * PORTAIL D'ACCÈS DIRECTION - BÂTI PLUS CONSTRUCTION SARL
 * Ce module gère l'authentification privilégiée pour l'administration du système.
 * Il isole les accès administratifs des accès clients pour renforcer la sécurité.
 */

session_start();
require_once '../includes/db_connect.php'; // Accès à la couche de données via le répertoire parent

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. COLLECTE SÉCURISÉE DES IDENTIFIANTS (III.2.3 : Sécurité)
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    // 2. VÉRIFICATION DANS LA TABLE DES ADMINISTRATEURS (III.5.2)
    // On isole les comptes administratifs des comptes clients pour plus de sécurité
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // 3. VALIDATION CRYPTOGRAPHIQUE
    if ($admin && password_verify($password, $admin['password'])) {
        // Initialisation de la session administrative
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Accès refusé : Identifiants non reconnus par le système.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès Sécurisé | Administration BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* --- DESIGN HAUTE SÉCURITÉ (III.6.3 : Ergonomie Administrative) --- */
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Fond sombre et professionnel avec l'image chantier2.jpg */
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 51, 102, 0.6)), 
                        url('../assets/img/chantier2.jpg') no-repeat center center/cover;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Animation d'apparition solennelle */
        @keyframes adminFadeIn {
            from { opacity: 0; transform: scale(0.9); filter: grayscale(1); }
            to { opacity: 1; transform: scale(1); filter: grayscale(0); }
        }

        .admin-login-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            border-top: 4px solid #f39c12; /* Rappel de la couleur accentuée */
            width: 100%;
            max-width: 420px;
            animation: adminFadeIn 1s ease-out;
            color: white;
            text-align: center;
        }

        .admin-login-card h2 {
            font-weight: 900;
            letter-spacing: 2px;
            margin-bottom: 5px;
            color: #fff;
        }

        .admin-login-card p {
            font-size: 0.8rem;
            color: #f39c12;
            text-transform: uppercase;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        /* Champs de saisie Admin */
        .form-group { position: relative; margin-bottom: 25px; text-align: left; }
        .form-group label { display: block; margin-bottom: 10px; font-size: 0.85rem; opacity: 0.9; }
        
        .form-group input {
            width: 100%;
            padding: 14px 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            color: #fff;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-group input:focus {
            background: rgba(0, 0, 0, 0.5);
            border-color: #f39c12;
            outline: none;
        }

        .btn-admin {
            width: 100%;
            padding: 16px;
            background: #f39c12;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-admin:hover {
            background: #d68910;
            box-shadow: 0 0 20px rgba(243, 156, 18, 0.4);
        }

        .error-box {
            background: rgba(231, 76, 60, 0.2);
            border-left: 4px solid #e74c3c;
            padding: 10px;
            margin-bottom: 25px;
            font-size: 0.85rem;
            color: #ff9999;
        }

        .footer-logo { margin-top: 30px; opacity: 0.5; font-size: 0.7rem; }
    </style>
</head>
<body>

    <div class="admin-login-card">
        <i class="fa-solid fa-shield-halved" style="font-size: 3rem; color: #f39c12; margin-bottom: 20px;"></i>
        <h2>DIRECTION</h2>
        <p>Console de Gestion BÂTI PLUS</p>

        <?php if(isset($error)): ?>
            <div class="error-box">
                <i class="fa-solid fa-lock-open"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label><i class="fa-solid fa-user-shield"></i> Identifiant Administrateur</label>
                <input type="text" name="username" placeholder="Saisir votre login" required>
            </div>
            
            <div class="form-group">
                <label><i class="fa-solid fa-key"></i> Clé de Sécurité</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-admin">Authentification</button>
        </form>

        <div class="footer-logo">
            <a href="../index.php" style="color:#fff; text-decoration:none;">← Retour au site public</a><br><br>
            &copy; 2026 Système de Gestion Intégré - BÂTI PLUS CONSTRUCTION SARL
        </div>
    </div>

</body>
</html>