SYSTÈME DE GESTION BÂTI PLUS CONSTRUCTION SARL
 Présentation du projet
Ce projet consiste en la création d'une plateforme web complète pour une entreprise de construction. Elle permet de gérer la vitrine de l'entreprise, les demandes de devis clients et une administration sécurisée pour la direction.

Technologies utilisées
Serveur : Apache (Environnement XAMPP)

Backend : PHP 8.2 (Architecture PDO pour la sécurité)

Base de données : MySQL (Moteur InnoDB)

Frontend : HTML5, CSS3 (Design Glassmorphism), JavaScript

Bibliothèques : FontAwesome 6.4 (Icônes)

 Installation en local (XAMPP)
Fichiers : Déposez le dossier du projet dans votre répertoire htdocs.

Base de données : - Créez une base nommée bati_plus dans phpMyAdmin.

Importez le fichier bati_plus.sql situé à la racine du projet.

Configuration : Le fichier includes/db_connect.php est configuré par défaut pour localhost sans mot de passe.

 Identifiants de test (Démo)
Espace Administration :

URL : admin_secret_99/login_admin.php

Login : Directeur

Pass : Test123

Espace Client :

Vous pouvez créer un compte via register.php ou utiliser un compte existant en base.

 Sécurité mise en place
Utilisation de requêtes préparées SQL pour stopper les injections.

Protection contre les failles XSS (htmlspecialchars).

Hachage des mots de passe via BCRYPT.

Isolation logique du répertoire admin.

 Structure des fichiers clés
index.php : Page d'accueil et statistiques.

process_devis.php : Moteur de traitement des demandes.

admin_secret_99/ : Dossier sécurisé de la direction.

includes/db_connect.php : Point central de connexion à la base de données.


Développé par Kass Exaucé - Janvier 2026

