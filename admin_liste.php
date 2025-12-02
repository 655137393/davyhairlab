<?php
session_start();
require_once 'connexionbd.php';

// Vérifier que l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    die("Accès refusé !");
}

// Récupération des utilisateurs
$stmt = $pdo->prepare("SELECT id, noms FROM utilisateurs ORDER BY noms ASC");
$stmt->execute();
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste Utilisateurs</title>
<style>
body { font-family: Arial,sans-serif; padding:20px; }
a.user-btn { 
    padding:10px 20px; margin:5px; cursor:pointer; border-radius:5px; border:1px solid #28a745; 
    background:#fff; color:#28a745; font-weight:bold; text-decoration:none; display:inline-block;
}
a.user-btn:hover { background:#28a745; color:#fff; }
</style>
</head>
<body>
<h2>Liste des utilisateurs</h2>

<?php
foreach ($utilisateurs as $user) {
    echo "<a class='user-btn' href='chat_panel.php?user_id={$user['id']}'>".htmlspecialchars($user['noms'])."</a>";
}
?>

</body>
</html>
