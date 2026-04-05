<?php
  $currentPage = $_GET['page']; 
?>
<nav class="navbar navbar-expand-lg navbar-dark cine-navbar">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">CineVerse</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

        <?php if ($isAdmin) { ?>
        
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'admin_site/dashboard') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=admin_site/dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'admin_site/list' || $currentPage == 'admin_site/create' || $currentPage == 'admin_site/update') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=admin_site/list">Movie</a></li>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'user/list' || $currentPage == 'user/delete' || $currentPage == 'user/create' || $currentPage == 'user/update') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=user/list">User</a></li>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'admin_site/review_list') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=admin_site/review_list">Review</a></li>
        <?php } ?>

        <?php if (!$isAdmin) { ?>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'user_site/home') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=user_site/home">Home</a></li>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'user_site/movies' || $currentPage == 'user_site/movie_detail') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=user_site/movies">Movies</a></li>
          <li class="nav-item"><a class="nav-link <?= ($currentPage == 'user_site/my_review') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=user_site/my_review">My Reviews</a></li>
           <li class="nav-item"><a class="nav-link <?= ($currentPage == 'user_site/my_watchlist') ? 'active' : '' ?>" href="<?= $bashUrl ?>?page=user_site/my_watchlist">Watchlist</a></li>
        <?php } ?>

        <!-- Auth Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle auth-btn" href="#" data-bs-toggle="dropdown">
            Account
          </a>
          <ul class="dropdown-menu dropdown-menu-end cine-dropdown">
            <?php if (!$user) { ?>
              <li><a class="dropdown-item" href="<?= $bashUrl ?>?page=login">Login</a></li>
              <li><a class="dropdown-item" href="<?= $bashUrl ?>?page=register">Register</a></li>
            <?php } else { ?>
              <li><a class="dropdown-item" href="<?= $bashUrl ?>?page=profile">Profile</a></li>
              <li><a class="dropdown-item text-danger" href="<?= $bashUrl ?>?page=logout">Logout</a></li>
            <?php } ?>
          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>