<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['email'])) {
    header("Location: register.php");
    exit();
}
$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$row   = mysqli_fetch_assoc($query);

?>
<!doctype html>
<html lang="en">
  <head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="final.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<!-- Nav-bar -->
<section id="nav-bar" style="margin-bottom: 140px;">
  <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">
      
      <!-- Logo -->
      <a class="navbar-brand" href="#">
        <img src="Screenshot 2025-09-15 235211.png" width="120" height="120" alt="Logo">
      </a>

      <!-- Toggle button -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" 
        aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="navbarScroll">
        <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll">

          <!-- Home -->
          <li class="nav-item">
            <a class="nav-link" href="final.html">HOME</a>
          </li>

          <!-- women -->
           <li class="nav-item">
            <a class="nav-link" href="WA.html">WOMEN</a>
          </li>

          <!-- men -->
           <li class="nav-item">
            <a class="nav-link" href="MA.html">MEN</a>
          </li>
          
          <!-- Join Us -->
          <li class="nav-item">
            <a class="nav-link" href="#">JOIN US</a>
          </li>

        </ul>

        <!-- Search + Login -->
        <form class="d-flex">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
        <a class="btn btn-outline-primary ms-2" href="register.php">Login</a>

      </div>
    </div>
  </nav>
</section>


 
    <!--home-->
    <section id="HOME">
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="cover5.jpg" class="d-block w-100" >
    </div>
    <div class="carousel-item">
      <img src="cover3.jpg" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="cover4.jpg" class="d-block w-100">
    </div>
    <div class="carousel-item">
      <img src="4.png" class="d-block w-100">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<br>

<h1>Trending Now...</h1>
<div class="card-group">
  <div class="card">
    <img src="trending5.webp">
    <div class="card-body">
      <p class="card-text"><small class="text-muted">Code:UP 5423<br><b>V Shaped Neck Balloon Sleeve Short Dress</b><br>Rs 4,995.00<br>or 3 installments of Rs 1,665.00 with <span style="color:rgb(213, 15, 38);"><b>koko</b></span></small></p>
    </div>
  </div>
  <div class="card">
    <img src="trending2.webp">
    <div class="card-body">
      <p class="card-text"><small class="text-muted">Code:UP 8453<br><b>Tee Love Front Long Sleeve Top</b><br>Rs 2,195.00<br>or 3 installments of Rs 731.00 with <span style="color:rgb(213, 15, 38);"><b>koko</b></span></small></p>
    </div>
  </div>
  <div class="card">
    <img src="trending3.webp" class="card-img-top">
    <div class="card-body">
      <p class="card-text"><small class="text-muted">Code:UP 5423<br><b>Men's Short Sleeve Casual Shirt</b><br>Rs 3,195.00<br>or 3 installments of Rs 1033.00 with <span style="color:rgb(213, 15, 38);"><b>koko</b></span></small></p>
    </div>
  </div>
  <div class="card">
    <img src="trending4.webp" class="card-img-top">
    <div class="card-body">
      <p class="card-text"><small class="text-muted"> 
        Code:UP 5423<br><b>Men's Front 91 Print White Sport T-shirt</b><br>Rs 2,195.00<br>or 3 installments of Rs 731.35 with <span style="color:rgb(213, 15, 38);"><b>koko</b></span></small></p>
    </div>
  </div>
</div>

</section>

<footer class="footer bg-dark text-white p-4">
  <div class="container">
    <div class="row">
      
      <!-- About -->
      <div class="col-md-4">
        <p>Velvet Vogue - Your trusted fashion partner.</p>
      </div>
      
      <!-- Quick Links -->
      <div class="col-md-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#home" class="text-white">Home</a></li>
          <li><a href="#about" class="text-white">About</a></li>
          <li><a href="#contact" class="text-white">Contact</a></li>
        </ul>
      </div>

      <!--catogories-->

      <div class="col-md-3">
        <h5>catogories</h5>
        <ul class="list-unstyled">
          <li><a href="men" class="text-white">MEN</a></li>
          <li><a href="#women" class="text-white">WOMEN</a></li>
          
        </ul>
      </div>
      
      <!-- Social Media -->
      <div class="col-md-3">
        <h5>Follow Us</h5>
        <a href="#" class="text-white me-2">Facebook</a>
        <a href="#" class="text-white me-2">Instagram</a>
        <a href="#" class="text-white">Twitter</a>
      </div>
      
    </div>
  </div>
  <div class="text-center mt-3">
    <p>&copy; 2025 Velvet Vogue. All Rights Reserved.</p>
  </div>


</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">

</script>



    
  </body>
</html>
