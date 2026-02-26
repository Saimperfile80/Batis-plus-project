<?php
/**
 * TRAITEMENT DES FLUX DE COMMUNICATION CLIENT - BÂTI PLUS CONSTRUCTION SARL
 * Ce script assure l'interfaçage entre le formulaire de contact et la couche de persistance des données
 * Référence :Orientation du choix des services et protocoles
 */

require_once 'includes/db_connect.php'; // Initialisation de la connexion à l'infrastructure de données via PDO

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    // Nettoyage et sécurisation des entrées utilisateur pour prévenir les attaques de type XSS (III.2.3)
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $sujet = htmlspecialchars($_POST['sujet']);
    $message = htmlspecialchars($_POST['message']);

    try {
        // Préparation de la requête SQL paramétrée pour garantir l'intégrité des données et contrer les injections SQL
        $sql = "INSERT INTO messages_contact (nom, email, sujet, message) 
                VALUES (:nom, :email, :sujet, :message)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':sujet' => $sujet,
            ':message' => $message
        ]);

        // Retour utilisateur via une interface de notification interactive et redirection vers le module d'accueil
        echo "<script>
                alert('Merci $nom ! Votre message a bien été enregistré. Notre équipe vous contactera sous peu.');
                window.location.href='contact.php';
              </script>";
    } catch (PDOException $e) {
        // Gestion des exceptions et isolation des erreurs techniques pour la maintenance (III.7.2)
        die("Erreur technique critique lors du traitement du message : " . $e->getMessage());
    }
}
?>