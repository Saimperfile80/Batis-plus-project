<?php
/**
 * MODULE DE GESTION DU PROFIL CLIENT - BÂTI PLUS CONSTRUCTION SARL
 * Ce fichier assure l'affichage sécurisé des données personnelles de l'utilisateur.
 * Il s'intègre dans la logique de gestion de compte et de suivi de relation client.
 */

session_start();
require_once '../includes/db_connect.php'; // Initialisation de la connexion à l'infrastructure de données

// Vérification de l'intégrité de la session et contrôle d'accès
if(!isset($_SESSION['user_id'])) { 
    // Redirection automatique si la tentative d'accès est non authentifiée
    header('Location: ../login.php'); 
    exit(); 
}

// Récupération des données utilisateur par requête préparée pour garantir la sécurité
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Notification système en cas d'absence de données cohérentes
if (!$user) {
    die("Erreur : Impossible de récupérer les informations de profil.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | BÂTI PLUS CONSTRUCTION SARL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background: #f4f7f6;">
    <header>
        <div class="logo">BÂTI PLUS</div>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="mes_devis.php">Mes Devis</a>
            <a href="../logout.php" style="color:red;" title="Déconnexion"><i class="fa-solid fa-power-off"></i></a>
        </nav>
    </header>

    <div class="main-content">
        <div class="form-card reveal" style="max-width:500px; margin:50px auto; display:block; border-top: 5px solid var(--primary-blue);">
            <h2 style="color:var(--primary-blue);"><i class="fa-solid fa-user-gear"></i> Mes Informations Professionnelles</h2>
            <p style="font-size: 0.9rem; color: #666; margin-bottom: 20px;">Gestion centralisée de votre identité numérique BÂTI PLUS.</p>
            
            <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
            
            <div style="line-height: 2;">
                <p>
                    <i class="fa-solid fa-user icon-blue" style="width:25px; color:var(--primary-blue);"></i> 
                    <strong>Nom :</strong> <?= htmlspecialchars($user['nom_complet']) ?>
                </p>
                <p>
                    <i class="fa-solid fa-envelope icon-blue" style="width:25px; color:var(--primary-blue);"></i> 
                    <strong>Email :</strong> <?= htmlspecialchars($user['email']) ?>
                </p>
                <p>
                    <i class="fa-solid fa-phone icon-blue" style="width:25px; color:var(--primary-blue);"></i> 
                    <strong>Téléphone :</strong> <?= htmlspecialchars($user['telephone']) ?>
                </p>
                <p>
                    <i class="fa-solid fa-calendar-check icon-blue" style="width:25px; color:var(--primary-blue);"></i> 
                    <strong>Membre depuis :</strong> <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                </p>
            </div>

            <a href="mes_devis.php" class="btn-submit" style="display:block; text-align:center; text-decoration:none; margin-top:30px; background: var(--accent-orange);">
                <i class="fa-solid fa-file-invoice"></i> VOIR MES DEVIS
            </a>
        </div>
    </div>

    <script src="../assets/js/animations.js"></script>
</body>
</html>