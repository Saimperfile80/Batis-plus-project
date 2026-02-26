<?php
/**
 * FORMULAIRE DE DEMANDE DE DEVIS - BÂTI PLUS CONSTRUCTION
 * Ce fichier permet aux utilisateurs authentifiés de soumettre un projet technique.
 * Il assure la sécurité d'accès et la collecte structurée des données clients.
 */

session_start();

/**
 * SÉCURITÉ : Vérification de l'authentification
 * Conformément aux bonnes pratiques, l'accès au formulaire de devis est réservé
 * aux utilisateurs possédant un compte pour garantir le suivi des dossiers.
 */
if(!isset($_SESSION['user_id'])) {
    // Redirection vers la page de connexion avec un message d'erreur explicite
    header('Location: login.php?error=auth_required');
    exit();
}

// Inclusion de la connexion à la base de données pour d'éventuels contrôles préalables
require_once 'includes/db_connect.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis Gratuit | BÂTI PLUS CONSTRUCTION SARL</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">BÂTI PLUS</div>
        <nav><a href="index.php"><i class="fa-solid fa-house"></i> Retour à l'accueil</a></nav>
    </header>

    <div class="main-content">
        <div class="form-card" style="max-width: 800px; margin: 0 auto; display: block;">
            <h2 style="text-align: center; color: var(--primary-blue);">
                <i class="fa-solid fa-file-invoice-dollar"></i> Demander un Devis Gratuit
            </h2>
            <p style="text-align: center; margin-bottom: 30px;">Remplissez ce formulaire pour recevoir une étude personnalisée de votre projet.</p>
            
            <form action="process_devis.php" method="POST">
                <div class="grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    
                    <div class="form-group">
                        <label><i class="fa-solid fa-user"></i> Nom et Prénom</label>
                        <input type="text" name="nom_prenom" placeholder="Votre nom complet" required>
                    </div>
                    
                    <div class="form-group">
                        <label><i class="fa-solid fa-envelope"></i> Email professionnel</label>
                        <input type="email" name="email" placeholder="exemple@domaine.com" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-phone"></i> Téléphone</label>
                        <input type="text" name="telephone" placeholder="+243..." required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-helmet-safety"></i> Type de projet</label>
                        <select name="type_projet" required>
                            <option value="">Sélectionnez un type</option>
                            <option value="Construction">Construction Neuve</option>
                            <option value="Rénovation">Rénovation / Extension</option>
                            <option value="Expertise">Expertise Technique / Audit</option>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label><i class="fa-solid fa-money-bill-wave"></i> Budget estimatif (USD)</label>
                        <input type="text" name="budget_estimatif" placeholder="Ex: 50.000$ - 100.000$" required>
                    </div>

                    <div class="form-group" style="grid-column: span 2;">
                        <label><i class="fa-solid fa-pen-to-square"></i> Description détaillée du projet</label>
                        <textarea name="description_projet" rows="5" placeholder="Détaillez vos besoins spécifiques..." required></textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit" style="width: 100%; margin-top: 20px;">
                    <i class="fa-solid fa-paper-plane"></i> ENVOYER MA DEMANDE DE DEVIS
                </button>
            </form>
        </div>
    </div>
</body>
</html>