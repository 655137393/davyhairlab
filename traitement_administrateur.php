<?php
require_once 'connexionbd.php';
if(isset($_POST['titre'])&& isset($_POST['petite_desc'])&& isset($_POST['description'])){
    $titre= htmlspecialchars($_POST['titre']);
    $petite_desc=htmlspecialchars($_POST['petite_desc']);
    $description=htmlspecialchars($_POST['description']);
    $image=$_FILES['image']['name'];
    $image_tmp=$_FILES['image']['tmp_name'];
     $nouveau= uniqid()."_".$image;
     move_uploaded_file($image_tmp ,"upload/" .$nouveau);
    $sql="INSERT INTO articles(titre,petite_desc,image,description) VALUES(?,?,?,?)";
    $stmt=$pdo->prepare($sql);
    if($stmt->execute([$titre,$petite_desc,$image,$description])){
$articles_id=$pdo->lastInsertID();
    $categories=($_POST['categories']);
foreach ($categories as $categories_id){
     $sql="INSERT INTO articles_categories(categories_id,articles_id) VALUES(?,?)";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$categories_id, $articles_id]);
}
header("location:index.php");
}
    }else{
        echo"tous les champs sont obligatoire";
 }

?>
