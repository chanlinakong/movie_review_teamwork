<?php
include './init/init.php';
$user = loggedInUser();// if never log in = null
$isAdmin = isAdmin();
include './includes/header.inc.php';
include './includes/navbar.inc.php';



$non_logged_in_pages = ['login', 'register'];
$landing_pages = ['user_site/home', 'user_site/movies', 'user_site/movie_detail'];
$admin_pages = [
    'admin_site/dashboard',
    'admin_site/create',
    'admin_site/delete',
    'admin_site/list',
    'admin_site/update',
    'admin_site/review_list',
    'admin_site/delete_review',
    'user/create',
    'user/list',
    'user/update',
    'user/delete'];
$user_pages = ['user_site/my_review', 'user_site/update_my_review', 'user_site/delete_my_review','user_site/my_watchlist','user_site/delete_my_watchlist'];
$logged_in_pages = ['profile', ...$admin_pages, ...$user_pages];
$pages = [...$non_logged_in_pages, 'logout', ...$logged_in_pages]; //array destructuring
$page = '';

if (isset($_GET['page'])) {
    $page = $_GET['page'];
}

if (empty($user) && in_array($page, $landing_pages)) {
    if ($page == 'user_site/home') {
        include './includes/carousel.php';
    }
    include './pages/' . $page . '.php';
} else if (empty($user) && empty($page)) {
    header('Location: ./?page=user_site/home');
    include './includes/carousel.php';
    exit;
}


if (in_array($page, $logged_in_pages) && empty($user)) {
    header('Location: ./?page=login');
    exit;
}

if (in_array($page, $non_logged_in_pages) && !empty($user)) {
    if ($isAdmin) {
        header('Location: ./?page=admin_site/dashboard');
    } else {
        header('Location: ./?page=user_site/home');
        include './includes/carousel.php';
    }
    exit;
}

if (in_array($page, $admin_pages) && !$isAdmin) {
    header('Location: ./?page=user_site/home');
    include './includes/carousel.php';
    exit;
}

if (in_array($page, $user_pages) && $isAdmin || in_array($page, $landing_pages) && $isAdmin) {
    header('Location: ./?page=admin_site/dashboard');
    exit;
}

if (!in_array($page, $pages) && !in_array($page, $landing_pages)) {
    header('Location: ./?page=user_site/home');
    include './includes/carousel.php';
    exit;
}

if (in_array($page, $pages) || in_array($page, $landing_pages) && !empty($user)) {
    if ($page == 'user_site/home') {
        include './includes/carousel.php';
    }
    include './pages/' . $page . '.php';
    //Link to Login if non-logged in user click my_review
}
?>

<?php
include './includes/footer.inc.php';
?>


<!-- what page header include in -->