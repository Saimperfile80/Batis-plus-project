<?php
/**
 * PORTFOLIO DES RÉALISATIONS - BÂTI PLUS CONSTRUCTION
 * Ce fichier affiche la galerie dynamique des projets de l'entreprise.
 * Il inclut un système de filtrage interactif côté client (JavaScript).
 */

session_start(); 
require_once 'includes/db_connect.php'; // Inclusion de la configuration PDO

try {
    // Récupération de tous les projets classés par année (du plus récent au plus ancien)
    // conformément aux exigences de mise en valeur du savoir-faire
    $query = $pdo->query("SELECT * FROM realisations ORDER BY annee DESC");
    $projets = $query->fetchAll();
} catch (PDOException $e) {
    // Arrêt du script en cas d'erreur de connexion à la base de données
    die("Erreur de base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Réalisations | BÂTI PLUS CONSTRUCTION SARL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Styles spécifiques au module de filtrage */
        .filter-container { text-align: center; margin-bottom: 40px; padding: 20px; }
        .filter-btn {
            background: white;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 10px 25px;
            margin: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
            border-radius: 50px;
        }
        .filter-btn.active, .filter-btn:hover {
            background: var(--primary-blue);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 51, 102, 0.2);
        }
       
        /* Gestion des transitions fluides pour l'affichage/masquage des projets */
        .gallery-item { 
            transition: opacity 0.4s ease, transform 0.4s ease; 
            transform-origin: center;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .hidden { display: none; opacity: 0; transform: scale(0.8); }
    </style>
</head>
<body>
    <header>
        <div class="logo">BÂTI PLUS CONSTRUCTION SARL</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="a_propos.php">À Propos</a>
            <a href="realisations.php" style="color:var(--accent-orange)">Réalisations</a>
            <a href="contact.php">Contact</a>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="client/mes_devis.php">Mes Devis</a>
                <a href="client/mon_compte.php" style="color:var(--accent-orange)">
                    <i class="fa-solid fa-user-circle"></i> <?= htmlspecialchars($_SESSION['user_nom']) ?>
                </a>
                <a href="logout.php"><i class="fa-solid fa-power-off"></i></a>
            <?php else: ?>
                <a href="login.php">Connexion</a>
                <a href="register.php" style="border:1px solid var(--accent-orange); padding:5px 10px; border-radius:4px;">S'inscrire</a>
            <?php endif; ?>

            <a href="devis.php" style="background:var(--accent-orange); padding:8px 15px; border-radius:4px; color:var(--primary-blue); font-weight:bold;">DEVIS GRATUIT</a>
        </nav>
    </header>

    <section class="hero" style="height: 250px;">
        <div class="reveal">
            <h1><i class="fa-solid fa-helmet-safety"></i> NOS RÉALISATIONS</h1>
            <p>Un savoir-faire technique éprouvé pour des infrastructures durables en RDC.</p>
        </div>
    </section>

    <div class="main-content">
        <div class="filter-container reveal">
            <button class="filter-btn active" onclick="filterSelection('all')"><i class="fa-solid fa-border-all"></i> Tous</button>
            <button class="filter-btn" onclick="filterSelection('Construction')"><i class="fa-solid fa-building"></i> Construction</button>
            <button class="filter-btn" onclick="filterSelection('Rénovation')"><i class="fa-solid fa-tools"></i> Rénovation</button>
            <button class="filter-btn" onclick="filterSelection('Expertise')"><i class="fa-solid fa-file-signature"></i> Expertise</button>
        </div>

        <div class="gallery-grid reveal" id="projectGallery">
            <?php if(empty($projets)): ?>
                <p style="text-align:center; grid-column: span 3; padding: 50px;">Aucun projet trouvé dans la base de données.</p>
            <?php else: ?>
                <?php foreach($projets as $p): ?>
    <div class="gallery-item <?= htmlspecialchars($p['type_projet']) ?>">
        <img src="assets/img/<?= htmlspecialchars($p['image_path']) ?>" alt="<?= htmlspecialchars($p['titre']) ?>" style="width:100%; height:250px; object-fit:cover;">
        <div style="padding:20px;">
            <span style="color:var(--accent-orange); font-weight:bold; font-size:0.8rem;">
                <i class="fa-solid fa-calendar-days"></i> <?= htmlspecialchars($p['annee']) ?> | 
                <i class="fa-solid fa-tag"></i> <?= strtoupper(htmlspecialchars($p['type_projet'])) ?>
            </span>
            <h3 style="margin: 10px 0; color:var(--primary-blue);"><?= htmlspecialchars($p['titre']) ?></h3>
            <p style="font-size:0.9rem; color:#666; margin-bottom:15px;"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
            
            <a href="details_projet.php?id=<?= $p['id'] ?>" style="display:inline-block; color:var(--primary-blue); text-decoration:none; font-weight:bold; border-bottom: 2px solid var(--accent-orange); padding-bottom:2px;">
                Voir la fiche technique →
            </a>
        </div>
    </div>
<?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <footer style="background:var(--primary-blue); color:white; text-align:center; padding:20px; margin-top:50px;">
        <p>&copy; 2024 BÂTI PLUS CONSTRUCTION - Tous droits réservés.</p>
    </footer>

    <script>
        /**
         * Gère le masquage et l'affichage des projets en fonction de la catégorie sélectionnée
         * @param {string} category - Le type de projet (Construction, Rénovation, etc.)
         */
        function filterSelection(category) {
            const items = document.querySelectorAll('.gallery-item');
            const buttons = document.querySelectorAll('.filter-btn');

            // Mise à jour visuelle des boutons (état actif)
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if(btn.textContent.trim().includes(category) || (category === 'all' && btn.textContent.trim().includes('Tous'))) {
                    btn.classList.add('active');
                }
            });

            // Application du filtre sur les cartes projets avec transition
            items.forEach(item => {
                if (category === 'all' || item.classList.contains(category)) {
                    item.style.display = "block";
                    // Petit délai pour permettre l'animation de scale/opacity
                    setTimeout(() => item.classList.remove('hidden'), 10);
                } else {
                    item.classList.add('hidden');
                    // Masquage complet après la durée de la transition CSS
                    setTimeout(() => item.style.display = "none", 400);
                }
            });
        }
    </script>
    <script src="assets/js/animations.js"></script>
</body>
</html>