<?php 
session_start();
require_once 'connexionbd.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ?');
$stmt->execute([$id]);
$articles= $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    section{
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    gap: 40px;
    padding: 20px;
    flex-wrap: wrap;
}

.image img{
    max-width: 100%;
    height: auto;
    border-radius: 10px;
}

.papa{
    max-width: 600px;
    width: 100%;
}

.texto{
    margin: 0;
    padding: 10px;
}

.da{
    background-color: #4e9af1;
    border: 2px solid #4e9af1;
    border-radius: 5px;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    display: inline-block;
    margin-top: 20px;
}

p{
    text-align: justify;
}

/* RESPONSIVE MOBILE */
@media (max-width: 768px){
    section{
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }

    .papa{
        width: 100%;
        padding: 0 15px;
    }

    .texto{
        padding: 0;
        margin: 0;
    }

    p{
        text-align: left;
    }
}

</style>
<body>
    <section>
        <div class="image">
<img src="upload/<?php echo htmlspecialchars($articles['image'])?>" alt="" width="700" height="600">
</div>
<div class="papa">
<div class="texto">
    <h2> <?= htmlspecialchars($articles['titre']) ?></h2><br><br>
    <p><?= htmlspecialchars($articles['description']) ?><br></p>
    <a class="da" href="utiisateurs.php"> prendre un rendez vous</a>
</div>
</div>
    </section>
</body>
</html>