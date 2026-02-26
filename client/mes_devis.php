<?php
session_start();
require_once '../includes/db_connect.php';


if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_email = $_SESSION['user_email'];

try {

    $stmt = $pdo->prepare("SELECT * FROM devis WHERE email = ? ORDER BY id DESC");
    $stmt->execute([$user_email]);
    $mes_demandes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Devis | BÂTI PLUS CONSTRUCTION SARL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; display: inline-block; }
        .status-pending { background: #fff3cd; color: #856404; border: 1px solid #ffeeba; } 
        .card-devis { 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            margin-bottom: 25px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border-left: 5px solid var(--primary-blue);
            transition: transform 0.3s ease;
        }
        .card-devis:hover { transform: scale(1.01); }
    </style>
</head>
<body style="background: #f0f2f5;">
    <header>
        <div class="logo">BÂTI PLUS</div>
        <nav>
            <a href="../index.php">Accueil</a>
            <a href="mon_compte.php">Mon Profil</a>
            <a href="../logout.php" style="color:red;"><i class="fa-solid fa-power-off"></i></a>
        </nav>
    </header>

    <div class="main-content" style="max-width: 900px; margin: 40px auto;">
        <div class="reveal">
            <h1><i class="fa-solid fa-folder-open" style="color:var(--primary-blue)"></i> Mes Demandes de Devis</h1>
            <p>Retrouvez ici l'historique et le suivi technique de vos projets.</p>
        </div>

        <?php if(empty($mes_demandes)): ?>
            <div class="form-card reveal" style="text-align:center; display:block; padding: 50px;">
                <i class="fa-solid fa-comment-slash" style="font-size: 3rem; color: #ccc;"></i>
                <p style="margin: 20px 0;">Vous n'avez pas encore soumis de projet de construction.</p>
                <a href="../devis.php" class="btn-submit" style="text-decoration:none; display: inline-block;">Démarrer un projet maintenant</a>
            </div>
        <?php else: ?>
            <?php foreach($mes_demandes as $d): ?>
                <div class="card-devis reveal">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span class="status-badge status-pending"><i class="fa-solid fa-spinner fa-spin"></i> Étude technique en cours</span>
                            <h3 style="margin:15px 0 5px 0; color:var(--primary-blue); font-size: 1.4rem;"><?= htmlspecialchars($d['type_projet']) ?></h3>
                            <p style="font-size:0.95rem; color:#444;"><strong>Budget estimatif :</strong> <span style="color: #27ae60; font-weight: bold;"><?= number_format((float)$d['budget_estimatif'], 2, ',', ' ') ?> $</span></p>
                        </div>
                        <div style="text-align:right;">
                            <small style="color: #888;">
                                <i class="fa-regular fa-calendar-alt"></i> Soumis le : 
                                <?php 
                                    // Correction Date 1970 : On vérifie si la date existe
                                    $date = (!empty($d['date_soumission'])) ? date('d/m/Y', strtotime($d['date_soumission'])) : "Date inconnue";
                                    echo $date;
                                ?>
                            </small>
                        </div>
                    </div>
                    <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">
                    <div style="background: #f9f9f9; padding: 15px; border-radius: 6px; border-left: 3px solid #ddd;">
                        <p style="font-style:italic; color:#555; margin:0;">"<?= nl2br(htmlspecialchars($d['description_projet'])) ?>"</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="../assets/js/animations.js"></script>
</body>
</html>