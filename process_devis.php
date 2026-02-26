<?php
/**
 * MOTEUR D'ENREGISTREMENT DES DEMANDES DE DEVIS - BÂTI PLUS CONSTRUCTION SARL
 * Ce composant gère la capture des spécifications techniques transmises par les prospects
 * Référence:Plan d'adressage et structuration des données métier
 */

require_once 'includes/db_connect.php'; // Appel de la configuration de la base de données centrale

if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    // Collecte et filtrage rigoureux des données transmises par le terminal client (III.6.3)
    $nom = htmlspecialchars($_POST['nom_prenom']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL); // Validation du format conforme de l'adresse email
    $telephone = htmlspecialchars($_POST['telephone']);
    $type = htmlspecialchars($_POST['type_projet']);
    $budget = htmlspecialchars($_POST['budget_estimatif']); 
    $description = htmlspecialchars($_POST['description_projet']); 

    try {
        // Structuration de la requête d'insertion avec des marqueurs nommés pour une meilleure lisibilité du code
        $sql = "INSERT INTO devis (nom_prenom, email, telephone, type_projet, budget_estimatif, description_projet) 
                VALUES (:nom, :email, :tel, :type, :budget, :descr)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':tel' => $telephone,
            ':type' => $type,
            ':budget' => $budget,
            ':descr' => $description
        ]);

        // Confirmation de la transmission réussie vers le système de gestion administratif (III.7.1)
        echo "<script>
                alert('Félicitations ! Votre demande de devis a été transmise avec succès. Notre équipe technique vous contactera sous 48h.'); 
                window.location.href='index.php';
              </script>";
    } catch (PDOException $e) {
        // Journalisation silencieuse de l'erreur pour ne pas exposer l'architecture interne à l'utilisateur final (III.2.3)
        die("Désolé, une erreur technique est survenue lors de l'archivage de votre demande. Veuillez réessayer plus tard.");
    }
}
?>