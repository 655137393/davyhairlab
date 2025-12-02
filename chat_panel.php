<?php
session_start();
require_once 'connexionbd.php';

// Vérifier que l'admin est connecté
if (!isset($_SESSION['admin_id'])) {
    die("Accès refusé !");
}
$admin_id = $_SESSION['admin_id'];

if (!isset($_GET['user_id'])) die("Utilisateur non sélectionné");
$user_id = (int) $_GET['user_id'];

// Envoi admin → utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $message = trim($_POST['message']);
    
    $stmt = $pdo->prepare("
        INSERT INTO messages (expéditeur_type, expéditeur_id, destinataire_type, destinataire_id, message, created_at)
        VALUES ('administrateur', ?, 'utilisateur', ?, ?, NOW())
    ");
    $stmt->execute([$admin_id, $user_id, $message]);
    header("Location: ".$_SERVER['PHP_SELF']."?user_id=".$user_id);
    exit;
}

// Récupération des messages (conversation admin ↔ utilisateur)
$stmt = $pdo->prepare("
    SELECT * FROM messages
    WHERE (expéditeur_type = 'administrateur' AND expéditeur_id = ? AND destinataire_type = 'utilisateur' AND destinataire_id = ?)
       OR (expéditeur_type = 'utilisateur' AND expéditeur_id = ? AND destinataire_type = 'administrateur' AND destinataire_id = ?)
    ORDER BY created_at ASC
");
$stmt->execute([$admin_id, $user_id, $user_id, $admin_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nom de l'utilisateur
$stmt2 = $pdo->prepare("SELECT noms FROM utilisateurs WHERE id = ?");
$stmt2->execute([$user_id]);
$user = $stmt2->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chat Admin - <?php echo htmlspecialchars($user['noms']); ?></title>
<style>
body { margin:0; font-family:Arial, sans-serif; background:#f7f7f7; }
.container { width:100%; max-width:600px; margin:0 auto; padding:15px; }
h2 { text-align:center; margin-bottom:15px; }
.chat-box { width:100%; height:65vh; overflow-y:auto; padding:15px; border:1px solid #ddd; border-radius:10px; background:#fff; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
.message { max-width:80%; padding:10px 14px; margin:8px 0; border-radius:12px; display:inline-block; font-size:15px; word-wrap:break-word; clear:both; }
.left { background:#e4e4e4; color:#000; float:left; }
.right { background:#28a745; color:#fff; float:right; }
.message strong { display:block; font-size:12px; margin-bottom:3px; opacity:0.8; }
.input-area { margin-top:15px; }
.input-area form { display:flex; gap:10px; }
.input-area input { flex:1; padding:12px; border-radius:8px; border:1px solid #ccc; font-size:16px; }
.input-area button { padding:12px 18px; background:#28a745; color:#fff; border:none; border-radius:8px; cursor:pointer; font-size:16px; }
.input-area button:hover { background:#1f7f36; }
@media(max-width:480px) {
    .message { max-width:90%; font-size:14px; }
    .chat-box { height:70vh; }
}
</style>
</head>
<body>

<div class="container">
    <h2>Conversation avec <?php echo htmlspecialchars($user['noms']); ?></h2>

    <div class="chat-box" id="chatBox">
        <?php
        foreach ($messages as $msg) {
            $class = ($msg['expéditeur_type'] === 'administrateur') ? 'right' : 'left';
            $name  = ($msg['expéditeur_type'] === 'administrateur') ? 'Admin' : 'Utilisateur';
            $text  = htmlspecialchars($msg['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            echo "<div class='message {$class}'><strong>{$name}:</strong> {$text}</div>";
        }
        ?>
    </div>

    <div class="input-area">
        <form method="post">
            <input type="text" name="message" placeholder="Écrire un message..." autocomplete="off" required>
            <button type="submit">Envoyer</button>
        </form>
    </div>
</div>

<script>
const chatBox = document.getElementById('chatBox');
chatBox.scrollTop = chatBox.scrollHeight;
</script>

</body>
</html>
