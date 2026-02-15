<header id="header" class="fixed-top">
    <div class="container" id="container-header">

      <div class="logo float-left">
        <h1 class="text-light"><a href="./"><span>Genética & Evolução</span></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->
      </div>
      <div class="col">
      <nav class="nav-menu float-right d-none d-lg-block" >
        <ul>
          <li class="<?php if($page == 'home') echo 'active' ?>"><a href="./">Home</a></li>
          <!-- <li><a href="#about">About Us</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#team">Team</a></li> -->
          <li class="drop-down"><a href="">Ensino de genética</a>
            <ul>
              <li><a href="gn.php">O gene nosso de cada dia</a></li>
              <li><a href="bio.php">A biologia e a química do DNA</a></li>
            </ul>
          </li>
          <li class="drop-down"><a href="">Ensino da Evolução</a>
            <ul>
              <li><a href="arvores.php">Árvores da vida</a></li>
            </ul>
          </li>
          <li class="<?php if($page == 'monitoria') echo 'active' ?>"><a href="./monitoria.php">Monitoria</a></li>
          <li class="<?php if($page == 'home') echo 'galeria' ?>"><a href="./galeria.php">Galeria</a></li>
          <!--<li><a href="#contact">Contato</a></li> -->
        </ul>
      </nav><!-- .nav-menu -->
      </div>
    </div>
</header>