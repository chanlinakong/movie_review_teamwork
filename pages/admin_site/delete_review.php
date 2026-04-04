<?php
if (isset($_GET['id'])) {
    $review_id = (int)$_GET['id'];
    
    if (deleteReview($review_id)) {
        // 1. Redirect IMMEDIATELY without showing a blank page or alert
        header("Location: ./?page=admin_site/review_list&msg=deleted");
        exit(); // Stop any further script execution
    } else {
        header("Location: ./?page=admin_site/review_list&msg=error");
        exit();
    }
} else {
    header("Location: ./?page=admin_site/review_list");
    exit();
}
?>