<?php
/**
 * PAGE À PROPOS - BÂTI PLUS CONSTRUCTION
 * Ce fichier présente l'identité, l'historique et les valeurs de l'entreprise.
 * Il sert à renforcer la crédibilité auprès des clients et partenaires.
 */

session_start(); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos | BÂTI PLUS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Styles spécifiques à la mise en page du contenu "Corporate" */
        .about-section { margin-bottom: 40px; }
        .expertise-badge { 
            display: inline-block; 
            background: #f8f9fa; 
            padding: 10px 20px; 
            margin: 5px; 
            border-left: 4px solid var(--accent-orange);
            font-weight: bold;
            color: var(--primary-blue);
            transition: 0.3s;
        }
        .expertise-badge:hover { transform: scale(1.05); background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .icon-blue { color: var(--primary-blue); margin-right: 10px; }
        .icon-orange { color: var(--accent-orange); margin-right: 10px; width: 25px; text-align: center; }
        .value-list li { margin-bottom: 15px; display: flex; align-items: center; }
    </style>
</head>
<body>
    <header>
        <div class="logo">BÂTI PLUS</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="a_propos.php" style="color:var(--accent-orange)">À Propos</a>
            <a href="realisations.php">Réalisations</a>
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

    <section class="hero" style="height: 300px;">
        <div class="reveal">
            <h1>NOTRE IDENTITÉ</h1>
            <p>Expertise, Rigueur et Passion pour la Construction en RDC.</p>
        </div>
    </section>

    <div class="main-content">
        <div class="form-card reveal" style="display:block; border-bottom: 5px solid var(--primary-blue);">
            
            <div class="about-section">
                <h2><i class="fa-solid fa-clock-rotate-left icon-blue"></i> Notre Historique</h2>
                <p>Fondée il y a plus de 15 ans, <strong>BÂTI PLUS</strong> a débuté comme une petite entreprise familiale spécialisée dans la rénovation. Grâce à notre rigueur technique, nous sommes devenus aujourd'hui un leader du BTP en RDC, accompagnant des projets d'envergure nationale.</p>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="reveal">
                    <h3 style="color:var(--primary-blue)"><i class="fa-solid fa-bullseye icon-blue"></i> Mission & Vision</h3>
                    <p><strong>Mission :</strong> Concevoir et réaliser des ouvrages durables qui respectent les normes de sécurité les plus strictes.</p>
                    <p><strong>Vision :</strong> Être le partenaire de référence pour la modernisation des infrastructures urbaines d'ici 2030.</p>
                </div>
                <div class="reveal">
                    <h3 style="color:var(--primary-blue)"><i class="fa-solid fa-gem icon-blue"></i> Nos Valeurs</h3>
                    <ul class="value-list" style="list-style: none; padding: 0;">
                        <li><i class="fa-solid fa-lightbulb icon-orange"></i> <span><strong>Innovation :</strong> Utilisation des technologies de pointe.</span></li>
                        <li><i class="fa-solid fa-shield-halved icon-orange"></i> <span><strong>Sécurité :</strong> Une politique "Zéro Accident" sur tous nos chantiers.</span></li>
                        <li><i class="fa-solid fa-handshake icon-orange"></i> <span><strong>Engagement :</strong> Respect absolu des délais et des budgets.</span></li>
                    </ul>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

            <div class="about-section reveal">
                <h2><i class="fa-solid fa-hard-hat icon-blue"></i> Nos Domaines d'Expertise</h2>
                <p>Nous intervenons sur toute la chaîne de valeur du bâtiment :</p>
                <div style="margin-top: 15px;">
                    <span class="expertise-badge"><i class="fa-solid fa-building"></i> Gros Œuvre</span>
                    <span class="expertise-badge"><i class="fa-solid fa-road"></i> Génie Civil</span>
                    <span class="expertise-badge"><i class="fa-solid fa-paint-roller"></i> Finitions</span>
                    <span class="expertise-badge"><i class="fa-solid fa-pen-ruler"></i> Études Techniques</span>
                    <span class="expertise-badge"><i class="fa-solid fa-leaf"></i> Rénovation Énergétique</span>
                </div>
            </div>
        </div>
    </div>

    <footer style="background:var(--primary-blue); color:white; text-align:center; padding:20px; margin-top:50px;">
        <p>&copy; 2024 BÂTI PLUS CONSTRUCTION - Tous droits réservés.</p>
    </footer>

    <script src="assets/js/animations.js"></script>
</body>
</html>