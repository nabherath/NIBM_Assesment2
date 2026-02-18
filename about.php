<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="about.css">
</head>
<body>
<nav class="navbar bg-primary navbar-expand-lg " data-bs-theme="dark">
  <div class="container-fluid">
  
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="home.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">User Details</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Products
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="shoes.php">Shoes</a></li>
            <li><a class="dropdown-item" href="waches.php">Wathces</a></li>
            <li><a class="dropdown-item" href="jewellery.php">Jewellery</a></li>
            <li><hr class="dropdown-divider"></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
           Sign Up
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="createAccount.php">Create Account</a></li>
            <li><a class="dropdown-item" href="login.php">Login</a></li>
            <li><hr class="dropdown-divider"></li>
          </ul>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<div class="about"><h1>About Us</h1>
<div class="picture"><img src="about.jpg" alt=""><div class="paragraph"><p>We are providing our customers with paper cups, biodegradable cups, disposable bowls, reusable plastic plates, tray paper, cling film, plastic cups, and much more are all part of our extensive selection. Additionally, we carry a wide selection of food packaging materials, including foil, plastic, and biodegradable containers. We are top providers of janitorial and hygiene chemical supplies, both branded and unbranded. We provide distribution services for businesses around the area. Additionally, we offer disposable protective clothing, medical and dental supplies, healthcare goods, and cleaning agents.
</p></div>
  <div class="paragraph2"><p>Online Shopping Mart is timeless, and few can match Mads and hand-braided bracelets and custom-made pieces. This skill has been passed down to the talented production team warehouse where each braided piece is handcrafted. Online shopping mart’s Jewels piece can be put together in any way our customers want using only the finest materials, our wide range of gemstones, and various colours of gold.</p></div>
 </div>
</div>

<form name ="aboutuse" method="post" action="about.js" onsubmit="return validateabout()">
<div class="container" >
    <div class="row justify-content-center">
      <div class="col-5 ">
        <div class="card-body">
          <form action="database/inquiry.php" method="post">
            <div class="row justify-content-center">
              <div class="col-8 ">
                <h1 class="text-center">Inquiry</h1>
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-8 ">
                <label for="">Name</label>
                  <input class="form-control" type="text" name="Name">
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-8 ">
                <label for="">Phone Number</label>
                  <input class="form-control" type="text" name="Phone">
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-8 ">
                <label for="">E-mail</label>
                  <input class="form-control" type="email" name="email">
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-8 ">
                <label for="">Decscription</label>
                  <input class="form-control" type="text" name="description">
              </div>
            </div>
            <div class="row justify-content-center">
              <div class="col-3">
                <input class="btn btn-primary" type="submit" value="Send" >
              </div>
              <div class="col-2">
                <input class="btn btn-danger" type="reset" value="Clear">
              </div>
            </div>
          
          </form>
        </div>
      </div>
    </div>
  </div>
    
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</html>