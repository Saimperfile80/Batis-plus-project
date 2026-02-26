<?php
/**
 * GESTION DU RÉPERTOIRE CLIENTS - BÂTI PLUS CONSTRUCTION
 * Ce fichier permet à l'administrateur de consulter la liste des utilisateurs inscrits.
 * Utile pour le suivi commercial et la vérification des comptes actifs.
 */

session_start();
require_once '../includes/db_connect.php';

/**
 * SÉCURITÉ : Vérification du rang administrateur
 * Empêche l'accès direct via l'URL par un utilisateur non autorisé.
 */
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

/**
 * RÉCUPÉRATION DES DONNÉES
 * Sélection de tous les utilisateurs classés par date d'inscription décroissante.
 */
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients inscrits | BÂTI PLUS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Mise en page structurelle du panneau d'administration */
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--primary-blue); color: white; padding: 25px; height: 100vh; position: sticky; top: 0; }
        .content { flex: 1; padding: 35px; background: #f8f9fa; }
        
        /* Styles de la table de données (Data Table) */
        .user-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .user-table th { background: #eee; padding: 15px; text-align: left; color: var(--primary-blue); }
        .user-table td { padding: 15px; border-bottom: 1px solid #f1f1f1; }
        .user-table tr:hover { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <nav class="sidebar">
            <h2 style="color:var(--accent-orange); font-size: 1.5rem;"><i class="fa-solid fa-users-gear"></i> ADMIN</h2>
            <hr style="opacity:0.2; margin: 20px 0;">
            <a href="dashboard.php" style="color:white; text-decoration:none; display:block; padding: 10px; background:rgba(255,255,255,0.1); border-radius:5px;">
                <i class="fa-solid fa-arrow-left"></i> Retour Dashboard
            </a>
        </nav>

        <main class="content">
            <div class="reveal">
                <h1>Répertoire des Clients</h1>
                <p>Liste exhaustive des comptes utilisateurs créés sur la plateforme.</p>
            </div>

            <div class="table-container reveal" style="margin-top: 30px;">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th><i class="fa-solid fa-user"></i> Nom</th>
                            <th><i class="fa-solid fa-envelope"></i> Email</th>
                            <th><i class="fa-solid fa-phone"></i> Téléphone</th>
                            <th><i class="fa-solid fa-calendar-check"></i> Date d'inscription</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['nom_complet']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= htmlspecialchars($u['telephone']) ?></td>
                            <td><?= date('d/m/Y à H:i', strtotime($u['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="../assets/js/animations.js"></script>
</body>
</html>