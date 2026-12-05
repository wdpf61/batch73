<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nexora — SaaS &amp; Digital Agency Bootstrap Theme</title>
  <meta name="description" content="Nexora is a premium Bootstrap 5 theme for SaaS startups, digital agencies, IT companies and consulting firms. Build a high-converting marketing website fast.">
  <meta name="keywords" content="SaaS theme, agency template, bootstrap 5 business theme, IT company website">
  <meta property="og:title" content="Nexora — Premium SaaS & Agency Bootstrap Theme">
  <meta property="og:description" content="A fully responsive, multi-page business and marketing theme built with Bootstrap 5.">
  <meta property="og:type" content="website">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%23155EEF'/%3E%3Ctext x='50' y='68' font-size='58' font-family='Arial' font-weight='800' fill='white' text-anchor='middle'%3EN%3C/text%3E%3C/svg%3E">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5.3 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Custom CSS -->
  <link href="css/custom.css" rel="stylesheet">
</head>
<body>

  <!-- NAVBAR -->
     <?php include_once "navbar.php" ?>

   <?php 
   
     if(isset($_GET["page"])){
       $page= $_GET["page"];

       if($page == "home"){
         include_once "home.php";
       }else if($page == "about"){
           include_once "about.php";
       }else if($page == "blog"){
         include_once "blog.php";
       }else if($page == "contact"){
          include_once "contact.php";
       }else if($page == "portfolio"){
          include_once "portfolio.php";
       }else if($page == "pricing"){
          include_once "pricing.php";
       }else if($page == "service"){
          include_once "services.php";
       }
     }else{
          include_once "home.php";
    }
   
   
   
   ?>

  <!-- FOOTER -->
   
  <?php include_once "footer.php" ?>

  <button class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/main.js"></script>
</body>
</html>
