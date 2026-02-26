<?php
/**
 * PAGE D'ACCUEIL PRINCIPALE - BÂTI PLUS CONSTRUCTION
 * Restauration des boutons Hero avec style Orange/Gris (III.7.1)
 */
session_start(); 
require_once 'includes/db_connect.php';

try {
    $queryStats = $pdo->query("SELECT * FROM stats");
    $stats = $queryStats->fetchAll();

    $queryServices = $pdo->query("SELECT * FROM services LIMIT 3");
    $services = $queryServices->fetchAll();

    $queryReal = $pdo->query("SELECT * FROM realisations ORDER BY id DESC LIMIT 3");
    $recentReal = $queryReal->fetchAll();
} catch (PDOException $e) { }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BÂTI PLUS | Accueil Professionnel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --dark-grey: #2d3436;
            --steel-grey: #f1f2f6;
            --bg-dark-blue: #0a192f;
        }
        body { background-color: var(--steel-grey); }
        header { background: var(--primary-blue); border-bottom: 3px solid var(--accent-orange); }

        .section-expertise { background: var(--dark-grey); color: white; padding: 80px 10%; }
        .section-expertise h2 { color: var(--accent-orange); }
        .section-expertise .card { 
            background: rgba(255,255,255,0.05); 
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            transition: 0.3s;
        }

        .section-real { background: #e9ecef; padding: 80px 10%; }
        .gallery-item { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .stats-bar { background: var(--bg-dark-blue); border-top: 4px solid var(--accent-orange); color: white; padding: 40px 0; }
        .stat-item h2 { color: var(--accent-orange); font-size: 2.5rem; }

        /* Style spécifique des boutons demandés */
        .btn-hero-orange {
            text-decoration: none; 
            width: auto; 
            background: var(--accent-orange); /* Orange Construction */
            color: var(--dark-grey) !important; /* Gris pour les écrits */
            padding: 14px 28px; 
            border-radius: 50px; 
            font-weight: bold; 
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4); 
            transition: 0.3s; 
            display: inline-flex; 
            align-items: center; 
            gap: 10px;
            border: none;
        }
        .btn-hero-orange:hover {
            transform: translateY(-3px);
            filter: brightness(1.1);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">BÂTI PLUS CONSTRUCTION SARL</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="a_propos.php">À Propos</a>
            <a href="realisations.php">Réalisations</a>
            <a href="contact.php">Contact</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="client/mes_devis.php">Mes Devis</a>
                <a href="client/mon_compte.php" style="color:var(--accent-orange)"><i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_nom']) ?></a>
                <a href="logout.php"><i class="fa-solid fa-power-off"></i></a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php" style="border:1px solid var(--accent-orange); padding:5px 10px; border-radius:4px;">S'inscrire</a>
            <?php endif; ?>
            <a href="devis.php" style="background:var(--accent-orange); padding:8px 15px; border-radius:4px; color:var(--primary-blue); font-weight:bold;">DEMANDER UN DEVIS</a>
        </nav>
    </header>

    <section class="hero">
        <div class="reveal">
            <h1>L'EXCELLENCE EN CONSTRUCTION</h1>
            <p>Expertise technique et solidité garantie pour tous vos projets en RDC.</p>
            
            <div style="display:flex; gap:15px; justify-content:center; margin-top:30px; flex-wrap: wrap;">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="devis.php" class="btn-hero-orange">
                        <i class="fa-solid fa-file-signature"></i> DEMANDER UN DEVIS MAINTENANT
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn-hero-orange">
                        <i class="fa-solid fa-right-to-bracket"></i> SE CONNECTER POUR UN DEVIS
                    </a>
                    <a href="register.php" class="btn-hero-orange">
                        <i class="fa-solid fa-user-plus"></i> CRÉER UN COMPTE
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section-expertise reveal">
        <h2 style="text-align:center; margin-bottom:40px; text-transform:uppercase; letter-spacing:2px;">Nos Domaines d'Expertise</h2>
        <div class="gallery-grid">
            <?php foreach($services as $service): ?>
                <div class="card">
                    <i class="fa-solid fa-<?= htmlspecialchars($service['icone'] ?? 'building') ?>" style="font-size: 2.5rem; color: var(--accent-orange); margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom:15px;"><?= htmlspecialchars($service['titre']) ?></h3>
                    <p style="opacity:0.8; font-size:0.9rem;"><?= htmlspecialchars($service['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 40px;">
            <a href="services.php" style="color: var(--accent-orange); font-weight: bold; text-decoration: none; border: 1px solid var(--accent-orange); padding: 10px 20px; border-radius: 5px;">
                DÉCOUVRIR TOUS NOS SERVICES
            </a>
        </div>
    </section>

    <section class="section-real reveal">
        <h2 style="text-align:center; color: var(--primary-blue); margin-bottom:40px;">Dernières Réalisations</h2>
        <div class="gallery-grid">
            <?php foreach($recentReal as $real): ?>
                <div class="gallery-item">
                    <img src="assets/img/<?= htmlspecialchars($real['image_path']) ?>" alt="Projet" style="width:100%; height:200px; object-fit:cover;">
                    <div style="padding:20px;">
                        <h3 style="color:var(--primary-blue); margin-bottom:10px;"><?= htmlspecialchars($real['titre']) ?></h3>
                        <a href="details_projet.php?id=<?= $real['id'] ?>" style="color:var(--accent-orange); text-decoration:none; font-weight:bold; font-size:0.9rem;">
                            VOIR LE PROJET <i class="fa-solid fa-arrow-right-long"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <div class="stats-bar reveal">
        <div style="display:flex; justify-content:space-around; flex-wrap:wrap; max-width:1200px; margin:0 auto;">
            <?php foreach($stats as $s): ?>
                <div class="stat-item" style="text-align:center; padding:20px;">
                    <h2><?= htmlspecialchars($s['valeur']) ?></h2>
                    <p style="text-transform:uppercase; font-size:0.8rem; letter-spacing:1px;"><?= htmlspecialchars($s['label']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer style="background:var(--primary-blue); color:white; text-align:center; padding:40px 20px; border-top: 5px solid var(--accent-orange);">
        <p>&copy; 2026 BÂTI PLUS CONSTRUCTION SARL - Tous droits réservés.</p>
    </footer>

    <script src="assets/js/animations.js"></script>
</body>
</html>