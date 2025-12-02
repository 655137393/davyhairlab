<?php

$user_id = $_GET["utilisateurs_id"];

$req = $pdo->prepare("SELECT * FROM messages WHERE utilisateurs_id = ? ORDER BY created_at ASC");
$req->execute([$utilisateurs_id]);

echo json_encode($req->fetchAll(PDO::FETCH_ASSOC));
