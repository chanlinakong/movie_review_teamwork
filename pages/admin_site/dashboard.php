<?php
// Get data using your existing functions
$movies = getMovielist();
$users = getUsers();
$reviews = getAdminReviews('latest');

// Count the results
$movieCount = $movies ? $movies->num_rows : 0;
$userCount = $users ? $users->num_rows : 0;
$reviewCount = $reviews ? $reviews->num_rows : 0;
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-white">CineVerse Admin Dashboard</h2>
            <p class="text-white">Welcome back! Logged in as User ID: <?= $_SESSION['user_id'] ?></p>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card card-box bg-total-movies h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                    <h6 class="text-uppercase small">Total Movies</h6>
                    <h2 class="display-4 fw-bold mb-0"><?= $movieCount ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-box bg-total-users h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                    <h6 class="text-uppercase small">Registered Users</h6>
                    <h2 class="display-4 fw-bold mb-0"><?= $userCount ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-box bg-total-reviews h-100">
                <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                    <h6 class="text-uppercase small">Total Reviews</h6>
                    <h2 class="display-4 fw-bold mb-0"><?= $reviewCount ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card dashboard-card-white shadow-sm border-0">
                <div class="card-header fw-bold pt-3 fw-bold border-bottom-0 pt-3">Quick Actions</div>
                <div class="list-group list-group-flush p-2">
                    <a href="./?page=admin_site/create" class="list-group-item list-group-item-action border-0 rounded mb-1">
                        <i class="bi bi-plus-circle me-2"></i> Add New Movie
                    </a>
                    <a href="./?page=admin_site/list" class="list-group-item list-group-item-action border-0 rounded mb-1">
                        <i class="bi bi-film me-2"></i> Manage Movies
                    </a>
                    <a href="./?page=admin_site/review_list" class="list-group-item list-group-item-action border-0 rounded mb-1">
                        <i class="bi bi-star me-2"></i> Moderate Reviews
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card dashboard-card-white shadow-sm border-0">
                <div class="card-header fw-bold pt-3 fw-bold border-bottom-0 pt-3">System Overview</div>
                <div class="card-body">
                    <p class="text-muted small">Your movie library is currently sorted by <strong>latest additions</strong>. Use the sidebar to perform management tasks.</p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Database Status:</span>
                        <span class="badge-connected">Connected</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span>Storage Path:</span>
                        <code class="small">./assets/movie_images/</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>