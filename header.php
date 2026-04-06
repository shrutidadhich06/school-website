<!DOCTYPE html>
<html lang="en">
<head>
    <title>GCA School</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light">
    <div class="container-fluid">
        <!-- Left side: Brand name -->
        <a class="navbar-brand" href="#"><img src="assets/image/b1.png" width: 67px;></a>
<h1 style="color:white;" >GCA School </h1>
        <!-- Toggler for off-canvas menu in mobile view -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Off-canvas menu items -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="background-color: #756AB6; color: #ffffff;" >
        <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasNavbarLabel">GCA School</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>  
                    <li class="nav-item">
                        <a class="nav-link" href="admission.php">Admission</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="frenchies.php">Franchise</a>
                    </li>
                  
                    <li class="nav-item">
                        <a class="nav-link" href="gallary.php">Gallary</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="awards.php">Awards</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="branches.php">Our Branches</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="" data-bs-toggle="modal" data-bs-target="#myModal">
                            <img src="assets/image/person.png" width="15" height="15">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- The Modal -->
<div class="modal fade" id="myModal">
  <div class="modal-dialog">
    <div class="modal-content purple-modal">
      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Login Form</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body">
        <form method="post" action="alogin.php" enctype="multipart/form-data">
          <div class="mb-3">
            <label for="name1" class="form-label">Name:</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Enter your name" required>
          </div>
          
          <div class="mb-3">
            <label for="password1" class="form-label">Password:</label>
            <input type="password" class="form-control" name= "password" id="password" placeholder="Enter your password" required>
          </div>
          
          <button type="submit" class="btn btn-light">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Bootstrap JS (make sure it's included) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<!-- Bootstrap JS (bundle) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
