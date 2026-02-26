<?php
session_start();
require_once 'includes/db_connect.php';

try {
    // On récupère TOUS les services sans limite pour la page dédiée
    $query = $pdo->query("SELECT * FROM services ORDER BY id ASC");
    $all_services = $query->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Services Détaillés | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .service-page-header {
            background: linear-gradient(rgba(0,31,63,0.85), rgba(0,31,63,0.85)), url('assets/img/chantier2.jpg');
            background-size: cover;
            background-position: center;
            padding: 120px 20px 60px;
            text-align: center;
            color: white;
        }
        .services-detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
            padding: 80px 10%;
            background: #fdfdfd;
        }
        .full-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            text-align: center;
            transition: 0.4s;
            border-top: 4px solid var(--accent-orange);
        }
        .full-card:hover { transform: translateY(-12px); }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #fff4e6;
            color: var(--accent-orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
        }
    </style>
</head>
<body>

    <section class="service-page-header">
        <h1>NOTRE SAVOIR-FAIRE</h1>
        <p>Une expertise complète pour des ouvrages d'exception en RDC</p>
    </section>

    <section class="services-detail-grid">
        <?php foreach($all_services as $s): ?>
            <div class="full-card reveal">
                <div class="icon-box">
                    <i class="fa-solid fa-<?= htmlspecialchars($s['icone'] ?? 'hammer') ?>"></i>
                </div>
                <h2 style="color: var(--primary-blue); margin-bottom: 15px;"><?= htmlspecialchars($s['titre']) ?></h2>
                <p style="color: #555; line-height: 1.8;"><?= htmlspecialchars($s['description']) ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <footer style="background:var(--primary-blue); color:white; text-align:center; padding:20px;">
        <p>&copy; 2024 BÂTI PLUS CONSTRUCTION - Tous droits réservés.</p>
    </footer>

    <script src="assets/js/animations.js"></script>
</body>
</html>