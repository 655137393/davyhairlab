<?php
require_once 'connexionbd.php';

$req = $pdo->query("
    SELECT DISTINCT utilisateurs.id, utilisateurs.noms
    FROM utilisateurs
    JOIN conversation ON conversation.utilisateurs_id = utilisateurs.id
    ORDER BY utilisateurs.id DESC
");

echo json_encode($req->fetchAll(PDO::FETCH_ASSOC));
