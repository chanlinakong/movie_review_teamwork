<?php

if(isset($_GET["id"])){
    $id = $_GET["id"];
}else{
    header("Location: ./?page=user_site/my_review");
    exit;
}
$targetReview = readReview($id);
if ($targetReview == null) {
    header("Location: ./?page=user_site/my_review");
    exit;
}

if (deleteReview($id)) {
    echo '
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Deleted!",
                text: "Your review has been deleted successfully.",
                icon: "success"
            }).then(() => {
                window.location.href = " ./?page=user_site/my_review";
            });
        });
    </script>
    ';
} else {
    echo '
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: "Failed!",
                    text: "Your review could not be deleted. Please try again.",
                    icon: "error"
                }).then(() => {
                    window.location.href = "./?page=user_site/my_review";
                });
            });
        </script>
    ';
}