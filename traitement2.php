<?php
require_once 'connexionbd.php';
if(isset($_POST['supprime'])){
    $id=$_POST['id'];
    $sql="DELETE FROM articles WHERE id=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$id]);
    header("location:administrateur.php");
exit;
}
?>