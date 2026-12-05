 <nav class="navbar navbar-expand-lg navbar-nexora fixed-top">
    <div class="container">
      <a class="navbar-brand navbar-brand-custom" href="index.html">Nexora<span>.</span></a>
      <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="bar"></span><span class="bar"></span><span class="bar"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">

         <?php 
          $menu = file("menu.txt");

          foreach($menu as $m){
            $me= strtoupper($m);
             echo "<li class='nav-item'><a class='nav-link nav2 active'  href='index.php?page=$m'>$me</a></li>";
          }
         
         
         ?>

         
          <!-- // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=about">About</a></li>
          // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=service">Services</a></li>
          // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=portfolio">Portfolio</a></li>
          // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=blog">Blog</a></li>
          // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=pricing">Pricing</a></li>
          // <li class="nav-item"><a class="nav-link nav2" href="index.php?page=contact">Contact</a></li> -->
          <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
            <a href="contact.html" class="btn btn-primary btn-sm-custom w-100">Get Started</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>