<?php
require_once '../includes/db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute([$user, $hashed_password]);
        $message = "<p style='color:green; font-weight:bold;'>Compte '$user' créé avec succès ! <br> ATTENTION : Supprimez ce fichier (create_admin.php) immédiatement de votre serveur.</p>";
    } catch (PDOException $e) {
        $message = "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Initialisation Admin | BÂTI PLUS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:#2c3e50; display:flex; align-items:center; justify-content:center; height:100vh; font-family:sans-serif;">
    <div class="form-card" style="width:450px; display:block; border-top: 5px solid var(--accent-orange);">
        <h2 style="text-align:center;">Initialisation du Système</h2>
        <p style="font-size:0.9rem; color:#666; text-align:center;">Créez votre identifiant de direction unique.</p>
        
        <?= $message ?>

        <form method="POST" style="margin-top:20px;">
            <div class="form-group">
                <label>Identifiant souhaité</label>
                <input type="text" name="username" placeholder="Ex: dir_bati_plus" required>
            </div>
            <div class="form-group">
                <label>Mot de passe robuste</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit" style="width:100%; background:var(--primary-blue);">CRÉER MON ACCÈS</button>
        </form>
    </div>
</body>
</html>