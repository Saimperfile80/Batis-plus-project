<?php
/**
 * PAGE DE CONTACT - BÂTI PLUS CONSTRUCTION
 * Ce fichier centralise les moyens de communication entre les clients et l'entreprise.
 * Il intègre un formulaire de message, des liens sociaux et une carte interactive.
 */

session_start(); 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | BÂTI PLUS CONSTRUCTION SARL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        /* Configuration de la zone d'affichage de la carte interactive */
        #map { height: 400px; width: 100%; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 2px solid white; }
        
        /* Grille responsive pour séparer le formulaire et la carte */
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .info-item { display: flex; align-items: center; gap: 10px; }
        .info-item i { color: var(--primary-blue); font-size: 1.2rem; }
        
        /* Style de la barre d'informations rapides (Bureau, Tel, Horaires) */
        .contact-info-bar { 
            display: flex; 
            justify-content: space-around; 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 20px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            flex-wrap: wrap;
            gap: 20px;
        }

        /* Module des réseaux sociaux pour la présence en ligne (Objectif 2.2) */
        .social-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            background: #fdfdfd;
            padding: 15px;
            border-radius: 50px;
            border: 1px solid #eee;
        }
        .social-link {
            width: 45px; height: 45px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%; color: white; text-decoration: none;
            font-size: 1.3rem; transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .social-link:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        .whatsapp { background: #25D366; }
        .facebook { background: #1877F2; }
        .instagram { background: #E4405F; }
        .twitter { background: #000000; } /* Identité visuelle X */

        /* Adaptation mobile pour la grille de contact */
        @media (max-width: 768px) { .contact-grid { grid-template-columns: 1fr; } .contact-info-bar { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body>
    <header>
        <div class="logo">BÂTI PLUS CONSTRUCTION SARL</div>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="a_propos.php">À Propos</a>
            <a href="realisations.php">Réalisations</a>
            <a href="contact.php" style="color:var(--accent-orange)">Contact</a>
            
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

    <section class="hero" style="height:250px;">
        <div class="reveal">
            <h1>NOUS CONTACTER</h1>
            <p>Une question ? Un projet ? Nos équipes vous répondent avec expertise en RDC.</p>
        </div>
    </section>

    <div class="main-content">
        <div class="contact-info-bar reveal">
            <div class="info-item">
                <i class="fa-solid fa-location-dot"></i>
                <span><strong>Bureau :</strong> 56 Av du 30juin, Kolwezi</span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-phone"></i>
                <span><strong>Tel :</strong> +243 994 768 123</span>
            </div>
            <div class="info-item">
                <i class="fa-solid fa-clock"></i>
                <span><strong>Horaires :</strong> Lun-Ven: 08h-17h</span>
            </div>
        </div>

        <div class="social-container reveal">
            <a href="https://wa.me/243994768123" class="social-link whatsapp" title="WhatsApp Business" target="_blank">
                <i class="fa-brands fa-whatsapp"></i>
            </a>
            <a href="https://facebook.com/batiplus" class="social-link facebook" title="Suivez-nous sur Facebook" target="_blank">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="https://instagram.com/batiplus_rdc" class="social-link instagram" title="Nos réalisations sur Instagram" target="_blank">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://twitter.com/batiplus" class="social-link twitter" title="Suivre notre actualité sur X" target="_blank">
                <i class="fa-brands fa-x-twitter"></i>
            </a>
        </div>

        <div class="contact-grid">
            <div class="form-card reveal">
                <h2><i class="fa-solid fa-paper-plane" style="color:var(--primary-blue); margin-right:10px;"></i>Envoyez un message</h2>
                <form action="process_contact.php" method="POST">
                    <div class="form-group">
                        <label>Nom Complet</label>
                        <input type="text" name="nom" placeholder="Ex: Jean Mukendi" required>
                    </div>
                    <div class="form-group">
                        <label>Email Professionnel</label>
                        <input type="email" name="email" placeholder="Ex: jean.m@entreprise.com" required>
                    </div>
                    <div class="form-group">
                        <label>Objet</label>
                        <input type="text" name="sujet" placeholder="Ex: Demande de partenariat">
                    </div>
                    <div class="form-group">
                        <label>Votre Message</label>
                        <textarea name="message" rows="5" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                    </div>
                    <button type="submit" class="btn-submit" style="width:100%; border-radius: 50px;">
                        <i class="fa-solid fa-share"></i> Envoyer le message
                    </button>
                </form>
            </div>

            <div class="reveal">
                <h2><i class="fa-solid fa-map-location-dot" style="color:var(--primary-blue); margin-right:10px;"></i>Localisation</h2>
                <div id="map"></div>
                <p style="margin-top:15px; font-size:0.9rem; color:#666; background: #fff; padding: 15px; border-radius: 8px; border-left: 4px solid var(--accent-orange);">
                    <i class="fa-solid fa-circle-info" style="color: var(--accent-orange);"></i> Nos bureaux sont ouverts pour vos dépôts de dossiers techniques et consultations.
                </p>
            </div>
        </div>
    </div>

    <footer style="background:var(--primary-blue); color:white; text-align:center; padding:20px; margin-top:50px;">
        <p>&copy; 2024 BÂTI PLUS CONSTRUCTION - Tous droits réservés.</p>
    </footer>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="assets/js/map.js"></script>
    <script src="assets/js/animations.js"></script>
</body>
</html>