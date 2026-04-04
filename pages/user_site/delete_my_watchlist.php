<?php
if (isset($_GET['id'])) {
    $movie_id = intval($_GET['id']);
    if (removeFromWatchlist($_SESSION['user_id'], $movie_id)) {
        echo '
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your watchlist has been deleted successfully.",
                        icon: "success"
                    }).then(() => {
                        window.location.href = " ./?page=user_site/my_watchlist";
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
                        text: "Your watchlist could not be deleted. Please try again.",
                        icon: "error"
                    }).then(() => {
                        window.location.href = "./?page=user_site/my_watchlist";
                    });
                });
            </script>
        ';
    }

}else{
    header("Location: ./?page=user_site/my_watchlist");
}
?>