<?php
/**
 * FICHE DÉTAILLÉE DU PROJET - BÂTI PLUS CONSTRUCTION SARL
 * Ce fichier gère l'affichage dynamique d'un projet spécifique via son identifiant (ID).
 * Il met en avant les aspects techniques et visuels
 */

require_once 'includes/db_connect.php'; // Connexion à la base de données via PDO

// 1. GESTION DU PARAMÈTRE D'ENTRÉE 
// On vérifie si l'ID est bien présent dans l'URL (ex: details_projet.php?id=12)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php'); // Redirection de sécurité si aucun ID n'est fourni
    exit();
}

$id = $_GET['id'];

try {
    // 2. RÉCUPÉRATION SÉCURISÉE : Sécurité contre l'injection SQL)
    // Utilisation d'une requête préparée pour protéger la base de données
    $query = $pdo->prepare("SELECT * FROM realisations WHERE id = ?");
    $query->execute([$id]);
    $projet = $query->fetch(); // Récupération des données du projet

    // Vérification de l'existence du projet dans le système
    if (!$projet) {
        die("Projet introuvable dans le système BÂTI PLUS.");
    }
} catch (PDOException $e) {
    // Gestion des erreurs serveurs 
    die("Erreur technique de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($projet['titre']) ?> | Fiche Technique BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* --- DESIGN ET EXPÉRIENCE UTILISATEUR --- */
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        
        /* 3. DÉFINITION DES ANIMATIONS CSS  */
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(1.05); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Conteneur principal avec ombre portée pour le relief */
        .details-container { 
            max-width: 1100px; 
            margin: 50px auto; 
            background: white; 
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            animation: slideUpFade 0.8s ease-out; 
        }

        /* Bannière visuelle: Présentation de l'architecture physique */
        .project-banner { width: 100%; height: 500px; overflow: hidden; }
        .project-banner img { 
            width: 100%; height: 100%; object-fit: cover; 
            animation: fadeInScale 1.2s ease-out; 
        }
        
        .project-content { padding: 40px; }

        /* Classes pour l'effet de révélation en cascade */
        .reveal-item { opacity: 0; animation: slideUpFade 0.6s ease-out forwards; }
        .delay-1 { animation-delay: 0.3s; }
        .delay-2 { animation-delay: 0.5s; }
        .delay-3 { animation-delay: 0.7s; }

        /* Badge technique */
        .info-badge { 
            background: var(--accent-orange); color: white; padding: 8px 20px; 
            border-radius: 50px; font-weight: bold; display: inline-block; margin-bottom: 20px;
        }
        
        h1 { color: var(--primary-blue); font-size: 2.5rem; margin-bottom: 10px; }
        .meta-info { color: #888; margin-bottom: 30px; display: flex; gap: 20px; }
        
        /* Zone de texte technique: Orientation du contenu) */
        .description-box { 
            line-height: 1.8; color: #444; font-size: 1.1rem; 
            border-left: 4px solid var(--accent-orange); padding: 20px; 
            background: #fff9f0; border-radius: 0 10px 10px 0; 
        }
        
        .back-btn { 
            display: inline-flex; align-items: center; gap: 10px; margin-top: 40px; 
            color: var(--primary-blue); text-decoration: none; font-weight: bold; transition: 0.3s; 
        }
        .back-btn:hover { transform: translateX(-5px); color: var(--accent-orange); }
    </style>
</head>
<body>
    <header style="background:var(--primary-blue); padding: 15px 5%; display: flex; justify-content: space-between; align-items: center;">
        <div class="logo" style="color:white; font-weight:bold; font-size:1.5rem;">BÂTI PLUS</div>
        <nav><a href="index.php" style="color:white; text-decoration:none;"><i class="fa-solid fa-house"></i> Accueil</a></nav>
    </header>

    <main class="details-container">
        <div class="project-banner">
            <img src="assets/img/<?= htmlspecialchars($projet['image_path']) ?>" alt="<?= htmlspecialchars($projet['titre']) ?>">
        </div>

        <div class="project-content">
            <div class="reveal-item">
                <span class="info-badge"><i class="fa-solid fa-hard-hat"></i> <?= htmlspecialchars($projet['type_projet']) ?></span>
                <h1><?= htmlspecialchars($projet['titre']) ?></h1>
            </div>
            
            <div class="meta-info reveal-item delay-1">
                <span><i class="fa-solid fa-calendar-check"></i> Réalisé en <?= htmlspecialchars($projet['annee']) ?></span>
                <span><i class="fa-solid fa-location-dot"></i> République Démocratique du Congo</span>
            </div>

            <div class="reveal-item delay-2">
                <h3 style="color:var(--primary-blue); margin-bottom:15px;">Détails techniques de l'ouvrage</h3>
                <div class="description-box">
                    <?= nl2br(htmlspecialchars($projet['description'])) ?>
                </div>
            </div>
            
            <div class="reveal-item delay-3">
                <a href="realisations.php" class="back-btn">
                    <i class="fa-solid fa-arrow-left"></i> Retour aux réalisations
                </a>
            </div>
        </div>
    </main>

    <footer style="text-align:center; padding:30px; color:#888;">
        &copy; 2026 BÂTI PLUS CONSTRUCTION - Excellence Technique et Innovation.
    </footer>
</body>
</html>