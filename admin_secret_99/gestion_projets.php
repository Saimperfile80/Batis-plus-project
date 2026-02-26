<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['image'])) {
    $titre = htmlspecialchars($_POST['titre']);
    $type  = $_POST['type'];
    $annee = $_POST['annee'];
    $desc  = htmlspecialchars($_POST['description'] ?? 'Projet Bâti Plus');
    
    $target_dir = "../assets/img/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0755, true); }
    
    $img_name    = $_FILES['image']['name'];
    $unique_name = time() . "_" . basename($img_name); 
    $target_file = $target_dir . $unique_name;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO realisations (titre, type_projet, annee, description, image_path) VALUES (?, ?, ?, ?, ?)");
        if($stmt->execute([$titre, $type, $annee, $desc, $unique_name])) {
            $message = "<p style='color:green; background:#d4edda; padding:10px; border-radius:5px;'>✔ Projet publié avec succès !</p>";
        }
    }
}

$projets = $pdo->query("SELECT * FROM realisations ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Portfolio | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: var(--primary-blue); color: white; padding: 25px; position: sticky; top: 0; height: 100vh; }
        .content { flex: 1; padding: 35px; background: #f8f9fa; }
        
        .sidebar-link { color: rgba(255,255,255,0.8); text-decoration: none; display: block; padding: 12px; border-radius: 8px; margin-bottom: 10px; }
        .sidebar-link.active { background: rgba(255,255,255,0.1); color: var(--accent-orange); }

        /* la grille" */
        .project-manager-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 25px; 
            margin-top: 30px; 
        }

        /* --- ANIMATIONS --- */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal { animation: fadeInUp 0.6s ease-out forwards; }

        .mini-card { 
            background: white; border-radius: 12px; overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); opacity: 0; 
            animation: fadeInUp 0.5s ease-out forwards;
            transition: 0.3s;
        }
        .mini-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .mini-card img { width: 100%; height: 180px; object-fit: cover; }

        /* Décalage pour l'effet de cascade */
        <?php for($i=1; $i<=10; $i++): ?>
            .mini-card:nth-child(<?= $i ?>) { animation-delay: <?= $i * 0.1 ?>s; }
        <?php endfor; ?>

        input, select, textarea { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <nav class="sidebar">
            <h2 style="color:var(--accent-orange);"><i class="fa-solid fa-screwdriver-wrench"></i> BÂTI PLUS</h2>
            <hr style="opacity:0.1; margin: 20px 0;">
            <ul style="list-style:none; padding:0;">
                <li><a href="dashboard.php" class="sidebar-link"><i class="fa-solid fa-chart-line"></i> Vue d'ensemble</a></li>
                <li><a href="gestion_projets.php" class="sidebar-link active"><i class="fa-solid fa-hammer"></i> Portfolio</a></li>
                <li><a href="liste_devis.php" class="sidebar-link"><i class="fa-solid fa-file-invoice"></i> Devis</a></li>
                <li><a href="utilisateurs.php" class="sidebar-link"><i class="fa-solid fa-users"></i> Clients</a></li>
                <li style="margin-top:40px;"><a href="../logout.php" class="sidebar-link" style="color:#ff7675"><i class="fa-solid fa-power-off"></i> Déconnexion</a></li>
            </ul>
        </nav>

        <main class="content">
            <div class="reveal">
                <h1>Contrôle du Portfolio</h1>
                <p>Mise à jour des chantiers et infrastructures visibles en galerie publique.</p>
                <?php if(isset($_GET['deleted'])): ?>
                    <p style="color:green; background:#d4edda; padding:10px; border-radius:5px;">✔ Projet supprimé avec succès.</p>
                <?php endif; ?>
                <?= $message ?>
            </div>

            <div class="form-card reveal" style="background:white; padding:30px; border-radius:15px; margin-top:20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <form method="POST" enctype="multipart/form-data">
                    <h3 style="color:var(--primary-blue); margin-bottom:20px;"><i class="fa-solid fa-circle-plus"></i> Ajouter un nouveau chantier</h3>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label>Nom du projet</label>
                            <input type="text" name="titre" placeholder="Désignation de l'ouvrage" required>
                        </div>
                        <div>
                            <label>Type de travaux</label>
                            <select name="type">
                                <option value="Construction">Construction</option>
                                <option value="Rénovation">Rénovation</option>
                                <option value="Expertise">Expertise Technique</option>
                            </select>
                        </div>
                    </div>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top:20px;">
                        <div>
                            <label>Année de réalisation</label>
                            <input type="number" name="annee" value="2026">
                        </div>
                        <div>
                            <label>Image du projet (JPG, PNG)</label>
                            <input type="file" name="image" required style="border:none; padding:5px;">
                        </div>
                    </div>
                    <div style="margin-top:20px;">
                        <label>Description technique (Besoins, solutions et matériaux)</label>
                        <textarea name="description" rows="3" placeholder="Détails de l'ouvrage..."></textarea>
                    </div>
                    <button type="submit" style="margin-top:25px; background:var(--primary-blue); color:white; border:none; padding:15px 30px; border-radius:8px; cursor:pointer; font-weight:bold;">
                        <i class="fa-solid fa-cloud-arrow-up"></i> PUBLIER LE PROJET
                    </button>
                </form>
            </div>

            <div class="project-manager-grid">
                <?php foreach($projets as $p): ?>
                <div class="mini-card">
                    <img src="../assets/img/<?= htmlspecialchars($p['image_path']) ?>" alt="">
                    <div style="padding:20px;">
                        <strong style="font-size:1.1rem;"><?= htmlspecialchars($p['titre']) ?></strong><br>
                        <small style="color:#666;"><?= htmlspecialchars($p['type_projet']) ?></small>
                        <div style="margin-top:15px; border-top:1px solid #eee; padding-top:10px;">
                            <a href="delete_projet.php?id=<?= $p['id'] ?>" style="color:#e74c3c; text-decoration:none; font-weight:500;" onclick="return confirm('Supprimer ce projet ?')">
                                <i class="fa-solid fa-trash-can"></i> Supprimer
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</body>
</html>