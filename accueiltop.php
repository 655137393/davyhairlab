<?php  
session_start();
require_once 'connexionbd.php';


$cat="homme";
$sql ="
SELECT a.*, GROUP_CONCAT(c.noms SEPARATOR ', ') AS categories
FROM articles a
LEFT JOIN articles_categories ac ON a.id = ac.articles_id
LEFT JOIN categories c ON ac.categories_id = c.id
WHERE c.noms = ?
GROUP BY a.id
ORDER BY a.id DESC LIMIT 9";
$stmt = $pdo->prepare($sql);
$stmt->execute([$cat]);
$articles=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!doctype html>
<html lang="en">
 <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>Carousel Template · Bootstrap v5.0</title>

    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">
    <!-- Load Require CSS -->
    <!-- Font CSS -->
    <link href="boxicon.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Load Tempalte CSS -->
    <link rel="stylesheet" href="templatemo.css">
    <!-- Custom CSS -->
 <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/carousel/">

   <link href="bootstrap.min.css" rel="stylesheet">  
<link rel="stylesheet" href="templatemo.css">
    <!-- Custom CSS -->
<!--
    <!-- Bootstrap core CSS -->
<link href="bootstrap.min.css" rel="stylesheet">
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }.moi{
        display: flex;
        flex-wrap: wrap;
        margin: 15px;
        text-align: center;
        justify-content: center;
      }.col-md-3 {
        margin: 20px;
      }.nav-link:hover{
background-color:  #4e9af1; 
border-radius: 5px;
border: none;
      }.mama{
        display:flex ;
        align-items: center;
        text-align: center;
        justify-content: center;
      }.featurette-heading{
        text-align: center;
      }.aude {
        background-color: #4e9af1;
        border-radius: 10px;
        height: 600px;
        width: 400px;

      }.form-control {
        text-decoration: none;
      }.age{
        text-decoration: none;
        color: white;
        background-color: red;
        height: 35px;
        border-radius: 5px;
        border: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="carousel.css" rel="stylesheet">
  </head>
  <body>
    
<header>
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><span style="color:blue;">D</span>avy <span style="color:blue;">H</span>air <span style="color:blue;">L</span>ab</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav me-auto mb-2 mb-md-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Homme</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="femmetop.php">Femme</a>
          </li>
            <li class="nav-item">
            <a class="nav-link active " href="admin_liste.php" >message</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active " href="administrateur.php" >publier une coiffure</a>
          </li>
        </ul>
        <form class="d-flex">
          <?php if(isset($_SESSION['noms'])): ?>
          <p class="form-control me-2" > <?= htmlspecialchars($_SESSION['noms']) ?> </p>
          <a href="" class="age">decon</a>
          <?php endif ?>
          
          
        </form>
      </div>
    </div>
  </nav>
</header>

<main>

  <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active davy">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"></svg>

        <div class="container">
          <div class="carousel-caption text-start">
            <h1>Example headline.</h1>
            <p>Some representative placeholder content for the first slide of the carousel.</p>
            <p><a class="btn btn-lg btn-primary" href="#">Sign up today</a></p>
          </div>
        </div>
      </div>
      <div class="carousel-item  dave">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"></svg>

        <div class="container">
          <div class="carousel-caption">
            <h1>Another example headline.</h1>
            <p>Some representative placeholder content for the second slide of the carousel.</p>
            <p><a class="btn btn-lg btn-primary" href="#">Learn more</a></p>
          
        </div>
      </div>
      </div>
      <div class="carousel-item davo">
        <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false"></svg>

        <div class="container">
          <div class="carousel-caption text-end">
            <h1>One more for good measure.</h1>
            <p>Some representative placeholder content for the third slide of this carousel.</p>
            <p><a class="btn btn-lg btn-primary" href="#">Browse gallery</a></p>
          </div>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>


  <!-- Marketing messaging and featurettes
  ================================================== -->
  <!-- Wrap the rest of the page in another container to center all the content. -->

  <div class="container marketing">
    <!-- Three columns of text below the carousel -->
    <div class="row">
      <?php foreach($articles as $article): ?>
      <div class="col-lg-4">
         
      <img src="upload/<?php echo htmlspecialchars($article['image'])?>" alt="" height="140" width="140">
        <h2><?= htmlspecialchars($article['titre'])?></h2>
        <p><?= htmlspecialchars($article['petite_desc'])?></p>
        <p><a class="btn btn-secondary" href="produit1.php?id=<?= htmlspecialchars($article['id']) ?>">View details &raquo;</a></p>
      </div><!-- /.col-lg-4 -->
    <?php endforeach ?>
    </div>

    <hr class="featurette-divider">

   <h2>populaires</h2><br> <br>
    <div class="row featurette">
      <div class="col-md-7 order-md-2">
        <h2 class="featurette-heading">cette coiffure lisse met en avant . <span class="text-muted">une finition soigner et fluides.</span></h2>
        <p class="lead">le lissage revele la structure du visage tout en apportant une allure simple 
          ,moderne et maitrisée.Une coiffure qui respire la precision.</p>
      </div>
      <div class="col-md-5">
       <img class="man"  src="images.jpeg" alt="" height="336" width="360">
      </div>
    </div>

    <hr class="featurette-divider">

    <div class="row featurette">
      <div class="col-md-7">
        <h2 class="featurette-heading">une coupe pensée pour mettre en valeur. <span class="text-muted">les traits du visage..</span></h2>
        <p class="lead">degradé precis ,ligne nette et definition propore.un style masculin moderne, concu pour rester impeccable du matin jusqu'au dernier redez-vous.</p>
      </div>
      <div class="col-md-5">
       <img class="man"  src="images (1).jpeg" alt="" height="336" width="360">
      </div>
    </div>


    <hr class="featurette-divider">

 <div class="row featurette">
      <div class="col-md-7 order-md-2">
        <h2 class="featurette-heading">cette coiffure lisse met en avant . <span class="text-muted">une finition soigner et fluides.</span></h2>
        <p class="lead">le lissage revele la structure du visage tout en apportant une allure simple 
          ,moderne et maitrisée.Une coiffure qui respire la precision.</p>
      </div>
      <div class="col-md-5">
       <img class="man"  src="images (6).jpeg" alt="" height="336" width="360">
      </div>
    </div>
<hr class="featurette-divider">

<h2>recent work</h2>
    <!-- /END THE FEATURETTES -->

  </div><!-- /.container -->
<div class="moi">
 <div class="col-md-3 mb-3">
                    <a href="#" class="recent-work card border-0 shadow-lg overflow-hidden">
                        <img class="recent-work-img card-img" src="images (3).jpeg" alt="Card image" height="350">
                        <div class="recent-work-vertical card-img-overlay d-flex align-items-end">
                            <div class="recent-work-content text-start mb-3 ml-3 text-dark">
                                <h3 class="card-title light-300">Dégradé</h3>
                                <p class="card-text">Dégradé propre,finition nette</p>
                            </div>
                        </div>
                    </a>
                </div><!-- End Recent Work -->

                <!-- Start Recent Work -->
                <div class="col-md-3 mb-3">
                    <a href="#" class="recent-work card border-0 shadow-lg overflow-hidden">
                        <img class="recent-work-img card-img" src="images (2).jpeg" alt="Card image"height="350">
                        <div class="recent-work-vertical card-img-overlay d-flex align-items-end">
                            <div class="recent-work-content text-start mb-3 ml-3 text-dark">
                                <h3 class="card-title light-300">coiffure enfant</h3>
                                <p class="card-text">coiffure enfant simple et stylée</p>
                            </div>
                        </div>
                    </a>
                </div><!-- End Recent Work -->

                <!-- Start Recent Work -->
                <div class="col-md-3 mb-3">
                    <a href="#" class="recent-work card border-0 shadow-lg overflow-hidden">
                        <img class="recent-work-img card-img" src="images (4).jpeg" alt="Card image"height="350">
                        <div class="recent-work-vertical card-img-overlay d-flex align-items-end">
                            <div class="recent-work-content text-start mb-3 ml-3 text-dark">
                                <h3 class="card-title light-300">contour</h3>
                                <p class="card-text">contours propre</p>
                            </div>
                        </div>
                    </a>
                </div>
                </div><!-- End Recent Work -->
                  <hr class="featurette-divider">

                  
                 <!-- Start Pricing Horizontal Section -->
    <section class="bg-light pt-sm-0 py-5">
        <div class="container py-5">

            <h1 class="h2 semi-bold-600 text-center mt-2">vos prix</h1>
            <p class="text-center pb-5 light-300">des styles forts ,à des prix qui restent légers.</p>

            <!-- Start Pricing Horizontal -->
            <div class="pricing-horizontal row col-10 m-auto d-flex shadow-sm rounded overflow-hidden bg-white">
                <div class="pricing-horizontal-icon col-md-3 text-center bg-secondary text-light py-4">
                    <i class="display-1 bx bx-package pt-4"></i>
                    <h5 class="h5 semi-bold-600 pb-4 light-300">simple</h5>
                </div>
                <div class="pricing-horizontal-body offset-lg-1 col-md-5 col-lg-4 d-flex align-items-center pl-5 pt-lg-0 pt-4">
                    <ul class="text-left px-4 list-unstyled mb-0 light-300">
                        <li><i class="bx bxs-circle me-2"></i>coupe simple</li>
                        <li><i class="bx bxs-circle me-2"></i>coupe lisse</li>
                        <li><i class="bx bxs-circle me-2"></i>2 niveau</li>
                    </ul>
                </div>
                <div class="pricing-horizontal-tag col-md-4 text-center pt-3 d-flex align-items-center">
                    <div class="w-100 light-300">
                        <p><h4>1000 f</h4></p>
                        <a href="connexion.php" class="btn rounded-pill px-4 btn-outline-primary mb-3">prendre un rendez-vous</a>
                    </div>
                </div>
            </div>
            <!-- End Pricing Horizontal -->

            <!-- Start Pricing Horizontal -->
            <div class="pricing-horizontal row col-10 m-auto d-flex shadow-sm rounded overflow-hidden my-5 bg-white">
                <div class="pricing-horizontal-icon col-md-3 text-center bg-secondary text-light py-4">
                    <i class="display-1 bx bx-package pt-4"></i>
                    <h5 class="h5 semi-bold-600 pb-4 light-300">standard</h5>
                </div>
                <div class="pricing-horizontal-body offset-lg-1 col-md-5 col-lg-4 d-flex align-items-center pl-5 pt-lg-0 pt-4">
                    <ul class="text-left px-4 list-unstyled mb-0 light-300">
                        <li><i class="bx bxs-circle me-2"></i>degradée simple + barbe</li>
                        <li><i class="bx bxs-circle me-2"></i> degradée avec teinture</li>
                        <li><i class="bx bxs-circle me-2"></i>3 niveau + teinture</li>
                        <li><i class="bx bxs-circle me-2"></i>3 niveau + barbe</li>
                    </ul>
                </div>
                <div class="pricing-horizontal-tag col-md-4 text-center pt-3 d-flex align-items-center">
                    <div class="w-100 light-300">
                        <p><h4>2000 f</h4></p>
                        <a href="connexion.php" class="btn rounded-pill px-4 btn-outline-primary mb-3">prendre un rendez-vous</a>
                    </div>
                </div>
            </div>
            <!-- End Pricing Horizontal -->

            <!-- Start Pricing Horizontal -->
            <div class="pricing-horizontal row col-10 m-auto d-flex shadow-sm rounded overflow-hidden bg-white">
                <div class="pricing-horizontal-icon col-md-3 text-center bg-secondary text-light py-4">
                    <i class="display-1 bx bx-package pt-4"></i>
                    <h5 class="h5 semi-bold-600 pb-4 light-300">pro</h5>
                </div>
                <div class="pricing-horizontal-body offset-lg-1 col-md-5 col-lg-4 d-flex align-items-center pl-5 pt-lg-0 pt-4">
                    <ul class="text-left px-4 list-unstyled mb-0 light-300">
                        <li><i class="bx bxs-circle me-2"></i>4 niveau + teinture +pommade</li>
                        <li><i class="bx bxs-circle me-2"></i>degradée + teinture + pommade</li>
                        <li><i class="bx bxs-circle me-2"></i>coupe lisse + pommade</li>
                    </ul>
                </div>
                <div class="pricing-horizontal-tag col-md-4 text-center pt-3 d-flex align-items-center">
                    <div class="w-100 light-300">
                        <p><h4>5000 f</h4></p>
                        <a href="connexion.php" class="btn rounded-pill px-4 btn-outline-primary mb-3">prendre un rendez vous</a>
                    </div>
                </div>
            </div>

       <hr class="featurette-divider">
  <!-- FOOTER -->
  <footer class="container">
    <p class="float-end"><a href="#">Back to top</a></p>
    <p>&copy; 2017–2021 Company, Inc davykengne237@gmail.com. &middot; <a href="#">Privacy</a> &middot; <a href="#">Terms</a></p>
  </footer>
</main>


    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Load jQuery require for isotope -->
    <!-- Isotope -->
    <!-- Page Script -->
    
    <!-- Templatemo -->
    <script src="assets/js/templatemo.js"></script>
    <!-- Custom -->
  </body>
</html>
