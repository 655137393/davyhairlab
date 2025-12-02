<?php
session_start();
require_once 'connexionbd.php';

if (!isset($_SESSION['id'])) die("Vous devez être connecté !");
$utilisateur_id = (int) $_SESSION['id'];

// Envoi d’un message vers l’admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $message = trim($_POST['message']);
    $stmt = $pdo->prepare("
        INSERT INTO messages (utilisateurs_id, destinataire_id, sender, message, created_at)
        VALUES (?, 0, 'utilisateur', ?, NOW())
    ");
    $stmt->execute([$utilisateur_id, $message]);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// Récupération des messages entre utilisateur et admin
$stmt = $pdo->prepare("
    SELECT * FROM messages
    WHERE (utilisateurs_id = ? AND destinataire_id = 0)
       OR (utilisateurs_id = 0 AND destinataire_id = ?)
    ORDER BY created_at ASC
");
$stmt->execute([$utilisateur_id, $utilisateur_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Chat Utilisateur</title>
<style>
body { margin:0; font-family:Arial,sans-serif; background:#fff; }
.container { width:100%; max-width:600px; margin:20px auto; }
.chat-box { width:100%; height:450px; overflow-y:auto; padding:15px; border:1px solid #ddd; border-radius:10px; background:#fff; }
.message { max-width:70%; padding:10px 14px; margin:6px 0; border-radius:12px; display:inline-block; font-size:15px; word-wrap:break-word; }
.message.right { background:#28a745; color:#fff; float:right; clear:both; }
.message.left { background:#e4e4e4; color:#000; float:left; clear:both; }
.message strong { display:block; font-size:12px; margin-bottom:3px; }
.input-area { margin-top:15px; }
.input-area form { display:flex; gap:10px; width:100%; }
.input-area input { flex:1; padding:10px; border-radius:8px; border:1px solid #ccc; }
.input-area button { padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:8px; cursor:pointer; }
.input-area button:hover { background:#1f7f36; }
</style>
</head>
<body>

<div class="container">
    <h2>Conversation avec l’Admin</h2>
    <div class="chat-box" id="chatBox">
        <?php
        foreach ($messages as $msg) {
            $class = ($msg['sender'] === 'administrateur') ? 'right' : 'left';
            $name  = ($msg['sender'] === 'administrateur') ? 'Admin' : 'Utilisateur';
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
