<?php
 session_start();
?>
<header>
  <nav class="navbar navbar-expand-lg bg-body-secondary shadow-lg">
    <div class="container">
      <a class="navbar-brand" href="/PHOTOGALLERY/">
        <img src="/PHOTOGALLERY/Assets/img/logo.png" class="rounded-5" height="40px">
        <span class="fw-light ms-1">My Gallery</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class="bi bi-list display-3 fw-bold"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto ">
          <li class="nav-item">
            <a class="nav-link" href="/PHOTOGALLERY/pages/upload.php">Upload Photo</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/PHOTOGALLERY/">Gallery</a>
          </li>
          <?php if (isset($_SESSION['username'])): ?>

            <div class="dropdown">
              <a href="#" class="d-flex align-items-center link-body-emphasis text-decoration-none dropdown-toggle pt-1"
                data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRpz5VijyKdjXDVlFBeNj0ObCEEX5uVVbyNgw&s" alt="profile" width="32" height="32" class="rounded-circle">
              </a>

              <ul class="dropdown-menu dropdown-menu-end text-small shadow">
                <li>
                  <span class="dropdown-item-text">
                    <a href="/PHOTOGALLERY/index.php" class="text-decoration-none"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                  </span>
                </li>
                <li><a class="dropdown-item" href="/PHOTOGALLERY/pages/upload.php">New Photo...</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item" href="/PHOTOGALLERY/controller/Logout.php">Sign out</a></li>
              </ul>
            </div>
          <?php else: ?>
            <li class="nav-item">
              <a class="nav-link" href="/PHOTOGALLERY/pages/login.php">Login</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/PHOTOGALLERY/pages/register.php">Register</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<?php session_abort(); ?>