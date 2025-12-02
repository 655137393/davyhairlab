<?php
session_start();
require_once 'connexionbd.php';
$categories=$pdo->query("SELECT*FROM categories")->fetchALL();
$articles=$pdo->query("SELECT*FROM articles")->fetchALL();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace Administrateur</title>
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #e1bee7);
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #4a148c;
      margin-bottom: 30px;
    }
    form {
      background: white;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      margin-bottom: 40px;
      max-width: 800px;
      margin-left: auto;
      margin-right: auto;
    }
    label {
      font-weight: bold;
      color: #4a148c;
    }
    input[type="text"],
    textarea,
    input[type="file"] {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      transition: all 0.3s;
    }
    input[type="text"]:focus,
    textarea:focus,
    input[type="file"]:focus {
      border-color: #8e24aa;
      box-shadow: 0 0 5px #ba68c8;
     
    }
    input[type="submit"],
    button {
      background: linear-gradient(135deg, #7b1fa2, #ab47bc);
      border: none;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }
    input[type="submit"]:hover,
    button:hover {
      background: linear-gradient(135deg, #6a1b9a, #9c27b0);
      transform: scale(1.05);
    }
    table {
      width: 95%;
      margin: 30px auto;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 15px;
      overflow: hidden;
    }
    th {
      background: #8e24aa;
      color: white;
      padding: 15px;
      text-align: center;
      text-transform: uppercase;
    }
    td {
      text-align: center;
      padding: 10px;
      border-bottom: 1px solid #eee;
    }
    tr:hover {
      background-color: #f3e5f5;
    }
    img {
      border-radius: 10px;
      transition: 0.3s;
    }
    img:hover {
      transform: scale(1.05);
    }
    .checkboxes {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 10px;
    }
    .checkboxes label {
      background: #f3e5f5;
      padding: 8px 15px;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s;
    }
    .checkboxes label:hover {
      background: #e1bee7;
    }
    @media (max-width: 768px) {
      table {
        font-size: 13px;
      }
      input[type="submit"],
      button {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <h1>🛍️ Tableau de bord Administrateur</h1>
  <h1>Formulaire d'ajout d'article</h1> 
  <form action="traitement_administrateur.php" method="POST" enctype="multipart/form-data">
    <label>Titre</label>
    <input type="text" name="titre">
    <label>petite description</label>
    <textarea name="petite_desc" placeholder="petite description..."></textarea>
    <label>Image</label>
    <input type="file" name="image">
     <label>description commplete</label>
    <textarea name="description" placeholder="description..."></textarea>
    <div class="checkboxes">
      <?php foreach($categories as $categorie): ?>
        <label>
          <input type="checkbox" name="categories[]" value="<?= $categorie['id'] ?>">
          <?= htmlspecialchars($categorie['noms']) ?>
        </label>
      <?php endforeach ?>
    </div>
    <br>
    <input type="submit" value="Ajouter l’article">
  </form>
   <h1>Tableau des articles</h1> 
  <table border="1" cellpadding="10">
    <tr>
       <th>id article</th>
      <th>titre</th>
      <th>petite_desc</th>
      <th>image</th>
      <th>description</th>
      
    </tr>
    <form action="traitement2.php" method="POST">
      <?php foreach($articles as $article): ?>
      <tr>
         <td><?= htmlspecialchars($article['id']) ?></td>
         <td><?= htmlspecialchars($article['titre']) ?></td>
        <td><?= htmlspecialchars($article['petite_desc']) ?></td>
        
        <td><?= htmlspecialchars($article['image']) ?></td>
        <td><?= htmlspecialchars($article['description']) ?></td>
        <td>
          <input type="hidden" name="id" value="<?= $article['id'] ?>">
          <button type="submit" name="supprime" onclick="return confirm('Supprimer <?= htmlspecialchars($article['titre']) ?> ?')">🗑️ Supprimer</button>
        </td>
      </tr>
      <?php endforeach ?>
    </form>
</body>
</html>