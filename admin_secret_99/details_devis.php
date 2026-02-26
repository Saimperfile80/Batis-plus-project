<?php
/**
 * CONSULTATION DÉTAILLÉE DES DEVIS - BÂTI PLUS CONSTRUCTION SARL
 * Ce module permet à la direction de consulter les spécifications d'une demande client.
 */

session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: liste_devis.php');
    exit();
}

$id_devis = $_GET['id'];

try {
    // Nouvelle requête simplifiée : on récupère tout directement depuis la table 'devis'
    $query = $pdo->prepare("SELECT * FROM devis WHERE id = ?");
    $query->execute([$id_devis]);
    $devis = $query->fetch();

    if (!$devis) { 
        die("Devis introuvable dans la base de données."); 
    }
} catch (PDOException $e) {
    die("Erreur système : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails Devis #<?= $devis['id'] ?> | Admin BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root { --primary-blue: #001f3f; --accent-orange: #f39c12; }
        body { background: #f4f7f6; display: flex; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        
        .sidebar { width: 250px; background: var(--primary-blue); min-height: 100vh; color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); padding: 40px; }

        /* --- SYSTÈME D'ANIMATION --- */
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-item { opacity: 0; animation: slideInUp 0.6s ease-out forwards; }
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }

        .details-card { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 30px; }
        .section-title { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; color: var(--primary-blue); display: flex; align-items: center; gap: 10px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px; }
        .info-item label { display: block; font-size: 0.8rem; color: #888; text-transform: uppercase; font-weight: bold; }
        .info-item p { font-size: 1.1rem; color: #333; margin: 5px 0; }

        .budget-badge { background: #e8f5e9; color: #2e7d32; padding: 10px 20px; border-radius: 10px; font-weight: bold; font-size: 1.2rem; }
        .back-link { text-decoration: none; color: var(--primary-blue); font-weight: bold; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; transition: 0.3s; }
        .back-link:hover { transform: translateX(-5px); color: var(--accent-orange); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2 style="color: var(--accent-orange);">BÂTI PLUS</h2>
        <hr style="opacity: 0.2; margin: 20px 0;">
        <nav style="display: flex; flex-direction: column; gap: 15px;">
            <a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a>
            <a href="gestion_projets.php" style="color: white; text-decoration: none;"><i class="fa-solid fa-hammer"></i> Portfolio</a>
            <a href="liste_devis.php" style="color: var(--accent-orange); text-decoration: none;"><i class="fa-solid fa-file-invoice"></i> Devis</a>
            <a href="utilisateurs.php" style="color: white; text-decoration: none;"><i class="fa-solid fa-users"></i> Clients</a>
        </nav>
    </div>

    <main class="main-content">
        <a href="liste_devis.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour à la liste</a>

        <div class="details-card animate-item">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
                <div>
                    <h1 style="margin: 0; color: var(--primary-blue);">Demande de Devis #<?= $devis['id'] ?></h1>
                    <p style="color: #666;">Soumis le <?= date('d/m/Y', strtotime($devis['date_soumission'])) ?></p>
                </div>
                <div class="budget-badge">
                    Budget Estimé : <?= number_format($devis['budget_estimatif'] ?? $devis['budget'] ?? 0, 2, ',', ' ') ?> $
                </div>
            </div>

            <div class="info-grid">
                <div class="animate-item delay-1">
                    <h3 class="section-title"><i class="fa-solid fa-user"></i> Coordonnées Client</h3>
                    <div class="info-item"><label>Nom complet</label><p><?= htmlspecialchars($devis['nom_prenom'] ?? $devis['u_nom']) ?></p></div>
                    <div class="info-item"><label>Email</label><p><?= htmlspecialchars($devis['email'] ?? $devis['u_email']) ?></p></div>
                    <div class="info-item"><label>Téléphone</label><p><?= htmlspecialchars($devis['telephone'] ?? $devis['u_tel'] ?? 'Non renseigné') ?></p></div>
                </div>

                <div class="animate-item delay-2">
                    <h3 class="section-title"><i class="fa-solid fa-compass-drafting"></i> Nature du Projet</h3>
                    <div class="info-item"><label>Type de travaux</label><p><?= htmlspecialchars($devis['type_projet']) ?></p></div>
                    <div class="info-item"><label>Statut du dossier</label><p><span style="color:var(--accent-orange)">En attente d'examen</span></p></div>
                </div>
            </div>

            <div class="animate-item delay-3">
                <h3 class="section-title"><i class="fa-solid fa-align-left"></i> Description du besoin</h3>
                <div style="background: #f9f9f9; padding: 25px; border-radius: 10px; line-height: 1.8; color: #444; border-left: 5px solid var(--accent-orange);">
                    <?= nl2br(htmlspecialchars($devis['description'])) ?>
                </div>

                <div style="margin-top: 40px; display: flex; gap: 15px;">
                    <button onclick="window.print()" class="btn-submit" style="background: var(--primary-blue); width: auto; cursor: pointer;">
                        <i class="fa-solid fa-print"></i> Imprimer
                    </button>
                    <a href="mailto:<?= $devis['email'] ?>" class="btn-submit" style="background: var(--accent-orange); text-decoration: none; width: auto; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-reply"></i> Contacter le client
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>