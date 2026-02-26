<?php
/**
 * GESTION DES DEMANDES DE DEVIS - BÂTI PLUS CONSTRUCTION SARL
 * Ce module permet à la direction de consulter et gérer les demandes de devis soumises par les clients.
 * Il assure un affichage sécurisé et structuré des informations critiques.
 */

session_start();
require_once '../includes/db_connect.php';

// Sécurité : Accès restreint à l'administrateur (III.5.1)
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

try {
    // Sélection de toutes les colonnes de la table devis triées par récence
    $devis = $pdo->query("SELECT * FROM devis ORDER BY date_soumission DESC")->fetchAll();
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Devis | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--primary-blue); color: white; padding: 25px; position: sticky; top: 0; height: 100vh; }
        .content { flex: 1; padding: 35px; background: #f8f9fa; }
        
        .sidebar-link { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px; border-radius: 8px; margin-bottom: 10px; transition: 0.3s; }
        .sidebar-link:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar-link.active { background: rgba(255,255,255,0.1); color: var(--accent-orange); }

        /* --- ANIMATIONS DE TABLEAU --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .devis-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .devis-table th { background: #eee; padding: 15px; text-align: left; color: var(--primary-blue); font-size: 0.9rem; }
        
        /* Animation appliquée aux lignes */
        .devis-table tbody tr { 
            opacity: 0; 
            animation: fadeInUp 0.5s ease forwards; 
            border-bottom: 1px solid #f1f1f1;
            transition: background 0.2s;
        }
        
        .devis-table tbody tr:hover { background: #fff9f0; }

        .devis-table td { padding: 15px; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .badge-const { background: #e3f2fd; color: #1976d2; }
        .badge-reno { background: #fff3e0; color: #f57c00; }
        .budget-amount { font-weight: bold; color: #27ae60; }

        .btn-view { color: var(--primary-blue); font-weight: bold; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: 0.3s; }
        .btn-view:hover { color: var(--accent-orange); transform: scale(1.05); }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <nav class="sidebar">
            <h2 style="color:var(--accent-orange);"><i class="fa-solid fa-hard-hat"></i> BÂTI PLUS</h2>
            <hr style="opacity:0.1; margin: 20px 0;">
            <ul style="list-style:none; padding:0;">
                <li><a href="dashboard.php" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a></li>
                <li><a href="gestion_projets.php" class="sidebar-link"><i class="fa-solid fa-hammer"></i> Portfolio</a></li>
                <li><a href="liste_devis.php" class="sidebar-link active"><i class="fa-solid fa-file-invoice"></i> Devis</a></li>
                <li><a href="utilisateurs.php" class="sidebar-link"><i class="fa-solid fa-users"></i> Clients</a></li>
                <li style="margin-top:40px;"><a href="../logout.php" class="sidebar-link" style="color:#ff7675"><i class="fa-solid fa-power-off"></i> Déconnexion</a></li>
            </ul>
        </nav>

        <main class="content">
            <h1 style="margin-bottom: 30px; color: var(--primary-blue);">Demandes de Devis Reçues</h1>
            
            <table class="devis-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Type de Projet</th>
                        <th>Budget Estimé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $delay = 0;
                    foreach($devis as $d): 
                        $delay += 0.1; // Incrémentation du délai pour l'effet cascade
                    ?>
                    <tr style="animation-delay: <?= $delay ?>s">
                        <td><?= date('d/m/Y', strtotime($d['date_soumission'])) ?></td>
                        <td>
                            <strong><?= htmlspecialchars($d['nom_prenom']) ?></strong><br>
                            <small style="color:#666;"><?= htmlspecialchars($d['email']) ?></small>
                        </td>
                        <td>
                            <span class="badge <?= ($d['type_projet'] == 'Rénovation') ? 'badge-reno' : 'badge-const' ?>">
                                <?= htmlspecialchars($d['type_projet']) ?>
                            </span>
                        </td>
                        <td class="budget-amount">
                            <?php 
                                $valeur = $d['budget_estimatif'] ?? $d['budget'] ?? $d['montant'] ?? 0;
                                echo number_format($valeur, 2, ',', ' ') . " $"; 
                            ?>
                        </td>
                        <td>
                            <a href="details_devis.php?id=<?= $d['id'] ?>" class="btn-view">
                                <i class="fa-solid fa-eye"></i> Voir les détails
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>