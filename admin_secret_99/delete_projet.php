<?php
/**
 * SUPPRESSION DE PROJET - BÂTI PLUS
 * Ce script gère la suppression d'un projet et de son image physique sur le serveur.
 */
session_start();
require_once '../includes/db_connect.php';

// Vérification de sécurité (Session Admin)
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // 1. Récupérer le nom de l'image avant de supprimer la ligne en BDD
    $stmt = $pdo->prepare("SELECT image_path FROM realisations WHERE id = ?");
    $stmt->execute([$id]);
    $projet = $stmt->fetch();

    if($projet) {
        // 2. Supprimer l'image physique dans le dossier assets/img/
        $file_path = "../assets/img/" . $projet['image_path'];
        if(file_exists($file_path)) {
            unlink($file_path);
        }

        // 3. Supprimer l'entrée dans la base de données
        $delete = $pdo->prepare("DELETE FROM realisations WHERE id = ?");
        $delete->execute([$id]);
    }
}

// Redirection vers la page de gestion avec un message de succès
header('Location: gestion_projets.php?deleted=1');
exit();