<?php
$id = $_GET["id"];
$targetReview = readReview($id);
if ($targetReview == null) {
    header("Location: ./?page=user_site/my_review");
    exit;
}

if(deleteReview($id)) {
    header("Location: ./?page=user_site/my_review");
    exit;
}else{
    echo '
        <div class="alert alert-danger" role="alert">
          Failed to Delete Review... 
          <a href="./?page=user_site/my_review">Go Back</a>
        </div>
    ';
}