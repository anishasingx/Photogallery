<?php
  session_start();
  if(isset($_SESSION["username"]))
  {
    
    header("Location: /PHOTOGALLERY/index.php?result=Already registered");
    exit;
  }
  session_abort();
?>
<!doctype html>
<html lang="en">

<head>
  <title>Photo Gallery</title>
  <!-- Required meta tags -->
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
  <link rel="stylesheet" href="../Assets/css/style.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
</head>

<body class="bg-body-secondary">
  <header>
    <!-- Header -->
    <?php include '../includes/header.php' ?>
  </header>
  <main class="">
    <!-- Banner -->
    <div class="banner">
      <img src="../Assets/img/banner.png" />
    </div>
    <div class="container">
      <div>
        <div class="display-4 my-3 text-primary" >Register Here</div>
      </div>
      <div class="row">
        <div class="col-12">
           <?php
            if(isset($_GET['success']))
            {  
              if(isset($_GET["success"]))
              {
                echo "<div class='my-3 alert alert-success'>".$_GET['success']."</div>";
              }
            }     
          ?>
          <form action="../controller/Register.php" method="post" class="p-4 rounded mb-5">
            <!-- Name -->
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" placeholder="Enter your name" required />
            </div>

            <!-- Username -->
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required />
            </div>

            <!-- Email -->
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Enter email" required />
            </div>

            <!-- Password -->
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required />
            </div>
            <!-- confirm Password -->
            <div class="mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="cpassword" class="form-control" placeholder="confirm password" required />
            </div>

            <!-- Gender -->
            <div class="mb-3">
              <label class="form-label">Gender</label><br />
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="Male" />
                <label class="form-check-label">Male</label>
              </div>

              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="Female" required/>
                <label class="form-check-label">Female</label>
              </div>

              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="gender" value="Other" />
                <label class="form-check-label">Other</label>
              </div>
            </div>
            <!-- P -->
            <div class="mb-3">
              <label class="form-label">Portfolio</label>
              <input type="url" name="portfolio" class="form-control" placeholder="portfolio"  />
            </div>

            <!-- Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-primary" name="register">Register</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </main>
  <footer>
    <!-- footer -->
    <?php include '../includes/footer.php' ?>
  </footer>
  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
    integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
    crossorigin="anonymous"></script>
</body>

</html>