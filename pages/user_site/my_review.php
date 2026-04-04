<?php
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
}
$my_reviews = getMovieReviewByUserId($user_id);
?>
<div class="container my-reviews-page">

    <!-- Page Title -->
    <div class="page-header">
        <h2>My Reviews</h2>
        <p>Manage and track all your movie reviews</p>
    </div>

    <!-- Reviews List -->
    <div class="reviews-grid">

        <?php
        if ($my_reviews != null) {
            while ($review = $my_reviews->fetch_object()) { ?>
                <div class="review-card">

                    <!-- Poster -->
                    <div class="review-poster">
                        <img src="<?= $review->poster ?>" alt="<?= $review->title ?>">
                    </div>

                    <!-- Content -->
                    <div class="review-content">
                        <!-- <h5 class="movie-title"></h5>
                    <h6></h6> -->
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="movie-title mb-0">
                                <?= $review->title ?>
                            </h6>
                            <h6 class="text-muted mb-0 small">
                                <?= date('M d, Y', strtotime($review->created_at)) ?>
                            </h6>
                        </div>

                        <!-- Rating -->
                        <div class="review-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $review->rating
                                    ? '<i class="fas fa-star"></i>'
                                    : '<i class="far fa-star"></i>';
                            }
                            ?>
                            <span><?= number_format($review->rating, 1) ?></span>
                        </div>

                        <!-- Review Text -->
                        <p class="review-text">
                            <?= $review->review_text ?>
                        </p>

                        <!-- Actions -->
                        <div class="review-actions">
                            <a href="./?page=user_site/movie_detail&movie_id=<?= $review->movie_id ?>" class="btn-edit">Edit</a>
                            <a href="./?page=user_site/delete_my_review&id=<?= $review->review_id ?>"
                                class="btn-delete">Delete</a>
                        </div>
                    </div>

                </div>
            <?php }
        } ?>

    </div>

    <!-- Empty State -->
    <?php if ($my_reviews == null) { ?>
        <div class="empty-state">
            <h4>No Reviews Yet</h4>
            <p>You haven't reviewed any movies.</p>
            <a href="?page=user_site/movies" class="btn-primary">Browse Movies</a>
        </div>
    <?php } ?>

</div>

<script>
    $(document).ready(function () {
        $('.btn-delete').click(function (e) {
            e.preventDefault();
            Swal.fire({
                title: "Delete this review?",
                text: "Once deleted, you won't be able to recover this review.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Delete",
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = $(this).attr('href');
                }
            });

        });
    });

</script>