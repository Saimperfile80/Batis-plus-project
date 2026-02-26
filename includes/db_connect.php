<?php
/**
 * CONFIGURATION DE LA CONNEXION À LA BASE DE DONNÉES
 * Ce script initialise l'interface PDO (PHP Data Objects) pour sécuriser 
 * les échanges entre l'application et le serveur MySQL.
 */

// Paramètres de connexion au serveur local (Environnement de développement)
$host   = "127.0.0.1";      // Adresse du serveur de base de données
$dbname = "bati_plus_db";   // Nom de la base de données BÂTI PLUS
$user   = "root";           // Identifiant de l'administrateur DB
$pass   = "";               // Mot de passe (vide par défaut sur XAMPP/WAMP)

try {
    /**
     * INITIALISATION DE PDO
     * L'encodage charset=utf8 est forcé pour garantir la compatibilité des caractères 
     * spéciaux (accents) dans les descriptions de chantiers.
     */
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

    /**
     * CONFIGURATION DES ATTRIBUTS DE SÉCURITÉ ET DÉBOGAGE
     * ATTR_ERRMODE => ERRMODE_EXCEPTION : Permet de capturer les erreurs SQL via le bloc catch.
     * ATTR_DEFAULT_FETCH_MODE => FETCH_ASSOC : Optimise la récupération des données sous forme de tableaux.
     */
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    /**
     * GESTION DES ERREURS CRITIQUES
     * On log l'erreur réelle dans les fichiers système du serveur pour le développeur,
     * mais on affiche un message neutre à l'utilisateur pour ne pas exposer 
     * les vulnérabilités de l'infrastructure (Sécurité III.2.3).
     */
    error_log($e->getMessage()); 
    die("Une erreur technique est survenue. Veuillez réessayer plus tard.");
}
?>