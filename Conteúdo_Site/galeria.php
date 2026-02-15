<?php
$page = 'galeria';

$dir_name = "./img/galeria";

$folders_name = open_folder();

$images = get_files($folders_name);

function open_folder()
{
  global $dir_name;

  if(is_dir($dir_name)){
      $folders = scandir($dir_name);
      foreach($folders as $f){
          if(!in_array($f,array(".","..")))
              $folders_name[] = $f;
      }

      return $folders_name;
  
  }
  echo "nenhuma pasta";
  return null;
}

function get_files($folders)
{
  global $dir_name;
  $img = [];
  foreach($folders as $f){
      $files = scandir($dir_name."/".$f);
      foreach($files as $file){
          if(!in_array($file,array(".",".."))){
              $img[$f][] = $file; 
              
          }
      }
  }

  return $img;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Ensino de Genética e Evolução :: Galeria</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Lato:400,300,700,900" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Amoeba - v2.0.0
  * Template URL: https://bootstrapmade.com/free-one-page-bootstrap-template-amoeba/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <?php require_once "./includes/header.php"; ?>
  <!-- End #header -->

  <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div class="hero-container">
      <h1>Galeria</h1>
        <a href="./" title="Voltar para o inicio" disabled class="btn-get-started scrollto">Home > Galeria</a>
      <!-- <a href="#about" class="btn-get-started scrollto">Get Started</a> -->
    </div>
  </section><!-- #hero -->

  <main id="main">

  
    <!-- ======= Our Portfolio Section ======= -->
    <section id="portfolio" class="portfolio section-bg">
      <div class="container">

        <div class="section-title">
          <h2>Divirta-se</h2>
        </div>
        
        <div class="row">
          <div class="col-lg-12">
            <ul id="portfolio-flters">
              <li data-filter="*" class="filter-active">Todos</li>
              <?php
                foreach($images as $folder_name => $f):
              ?>  
              <li data-filter=".<?=$folder_name?>"><?=$folder_name?></li>
              <?php  endforeach; ?>
            </ul>
          </div>
        </div>

        <div class="row portfolio-container">
        <?php 
          foreach($images as $folder_name => $folder): 
            foreach($folder as $file):
              $dir = "./img/galeria/".$folder_name."/".$file;
            
        ?>

          <div class="col-lg-4 col-md-6 <?=$folder_name?>">
            <div class="portfolio-item">
              <img src="<?=$dir?>" class="img-fluid" alt="">
              <div class="portfolio-info">
                <h3><a href="<?=$dir?>" data-gall="portfolioGallery" class="venobox" title="<?=$folder_name?>"></a></h3>
                <a href="<?=$dir?>" data-gall="portfolioGallery" class="venobox" title="<?=$folder_name?>"><i class="icofont-plus"></i></a>
              </div>
            </div>
          </div>

          <?php 
            endforeach;
            endforeach;
          ?>
          
        </div>

      </div>
    </section><!-- End Our Portfolio Section -->
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <?php require_once "./includes/footer.php"; ?>
  <!-- End #footer -->

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/venobox/venobox.min.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>