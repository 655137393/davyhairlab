<?php
require_once 'connexionbd.php';

$user_id = $_POST["utilisateurs_id"];
$message = $_POST["message"];
$sender  = $_POST["sender"]; // 'user' ou 'admin'

$req = $pdo->prepare("INSERT INTO messages (utilisateurs_id, sender, message) VALUES (?, ?, ?)");
$req->execute([$utilisateurs_id, $sender, $message]);

