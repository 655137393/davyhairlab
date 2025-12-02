<?php 
try{
    $pdo= new PDO("mysql:host=localhost;dbname=coiffure;charset=utf8","root","");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
   die("erreur" .$e->getMessage());
}

//try{
 //$pdo=new PDO("mysql:host=sql305.infinityfree.com;dbname=if0_40251631_info;charset=utf8","if0_40251631","kengne23702007");
//$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//}catch(PDOException $e){
//die("erreur:" .$e->getMessage());
 
 //}?>