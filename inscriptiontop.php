<?php
require_once 'connexionbd.php';
if(isset($_POST['noms'])&& isset($_POST['numero'])&& isset($_POST['mot_de_passe'])){
    $noms=htmlspecialchars($_POST['noms']);
      $numero=htmlspecialchars($_POST['numero']);
      $mot_de_passe=password_hash($_POST['mot_de_passe'],PASSWORD_DEFAULT);
      $sql="SELECT *FROM administrateur WHERE numero=?";
      $stmt=$pdo->prepare($sql);
      $stmt->execute([$numero]);
      $existe=$stmt->fetchAll();
      if($existe){
        $message="cet utilisateur existe déja";
      }else{
        $sql="INSERT INTO administrateur (noms,numero,mot_de_passe) VALUES(?,?,?)";
         $stmt=$pdo->prepare($sql);
      $stmt->execute([$noms,$numero,$mot_de_passe]);
      header("location:connexiontop.php");
      }
}
?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaires Modernes avec Icônes</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2c2f33, #3d3f45);
            color: #fff;
        }
        .container {
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
        }
        form {
            background-color: #1f2126;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            min-width: 300px;
        }
        h2 {
            margin-bottom: 20px;
            font-weight: 500;
            color: #f0f0f0;
            text-align: center;
        }h3{
           margin-bottom: 20px;
            font-weight: 500;
            color: red;
            text-align: center;  
        }
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
        }
        input {
            width: 100%;
            padding: 12px 15px 12px 40px; /* espace pour icône */
            border: none;
            border-radius: 8px;
            background-color: #2c2f33;
            color: #f0f0f0;
            font-size: 1rem;
        }
        input::placeholder {
            color: #888;
        }
        input:focus {
            outline: 2px solid #4e9af1;
            background-color: #34363b;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4e9af1;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            background-color: #3a7bd5;
        }
        .toggle-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #bbb;
            font-size: 0.9rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .toggle-link:hover {
            color: #fff;
        }
        @media (max-width: 700px) {
            .container {
                flex-direction: column;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Formulaire d'inscription -->
        <form method="post">
              <?php
        if(isset($message)): ?>
        <h3><?= htmlspecialchars($message) ?></h3>
        <?php endif ?><br><br>
        
            <h2>Inscription</h2>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" placeholder="Nom" name="noms" required>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="tel" placeholder="Numéro" name="numero" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Mot de passe" name="mot_de_passe" required>
            </div>
            <button type="submit">S'inscrire</button>
            <a href="connexiontop.php" class="toggle-link">Vous avez déjà un compte ? Connexion</a>
    </form>
            
        </body>
       </html>