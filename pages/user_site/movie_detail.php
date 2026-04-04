<?php
$movie_id = $_GET['movie_id'];

if (empty($movie_id)) {
    header("Location: ./?page=user_site/home");
    exit;
}

$movie_detail = getMovieDetailById($movie_id);
if (empty($movie_detail)) {
    header("Location: ./?page=user_site/home");
    exit;
}
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    $user_id = 0;
}
$reviewedMovie = getUserReviewdMovie($movie_id, $user_id);
$selectedRating = ($reviewedMovie !== null) ? $reviewedMovie->rating : 0;
$review_text_err = $rating_err =  $noChangeErr = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (loggedInUser() == null) {
        header("Location: ./?page=login");
        exit;
    }
    $movie_id = trim($_GET["movie_id"]);
    $rating = trim($_POST["rating"]);
    $review_text = trim($_POST["review_text"]);

    if (empty($review_text)) {
        $review_text_err = "Require Writing Review...";
    }

    if (empty($rating)) {
        $rating_err = "Require Rating...";
    }

    if ($reviewedMovie !== null) {
        if ($reviewedMovie->rating == $rating && $reviewedMovie->review_text == $review_text) {
            $noChangeErr = "Nothing changed. Please update your review before submitting.";
        }
    }

    if (empty($rating_err) && empty($review_text_err) && empty($noChangeErr)) {
        if ($reviewedMovie !== null) {
            if (updateReview($reviewedMovie->review_id, $rating, $review_text)) {
                $rating = $review_text = "";
                echo '
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            Swal.fire({
                                title: "Updated!",
                                text: "Your review has been updated successfully.",
                                icon: "success",
                            }).then(() => {
                                window.location.href = "?page=user_site/movie_detail&movie_id=' . htmlspecialchars($movie_id) . '";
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
                                text: "Your review could not be sent. Please try again.",
                                icon: "error"
                            }).then(() => {
                               window.location.href = "?page=user_site/movie_detail&movie_id=' . htmlspecialchars($movie_id) . '";
                            });
                        });
                    </script>
                ';
            }
        } else {
            if (createReview($user_id, $movie_id, $rating, $review_text)) {
                $rating = $review_text = "";
                echo '
                    <script>
                        document.addEventListener("DOMContentLoaded", function() {
                            Swal.fire({
                                title: "Submitted!",
                                text: "Your review has been posted successfully.",
                                icon: "success",
                            }).then(() => {
                                window.location.href = "?page=user_site/movie_detail&movie_id=' . htmlspecialchars($movie_id) . '";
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
                                text: "Your review could not be sent. Please try again.",
                                icon: "error"
                            }).then(() => {
                               window.location.href = "?page=user_site/movie_detail&movie_id=' . htmlspecialchars($movie_id) . '";
                            });
                        });
                    </script>
                ';
            }
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_watchlist'])) {
    $movie_id = intval($_GET['movie_id']);
    addToWatchlist($_SESSION['user_id'], $movie_id);
    header("Location: ?page=user_site/movie_detail&movie_id=$movie_id");
    exit;
}
?>

<div class="movie-detail-container">
    <!-- HERO SECTION -->
    <div class="movie-hero movie-detail-bg">
        <div class="overlay"></div>

        <div class="container movie-hero-content">
            <!-- Poster -->
            <div class="poster">
                <img src="<?= $movie_detail->poster ?>" alt="<?= $movie_detail->title ?>">
            </div>

            <!-- Info -->
            <div class="movie-info">
                <h1>
                    <?= $movie_detail->title ?>
                </h1>

                <!-- Rating -->
                <div class="rating">
                    <?php
                    $rating = round($movie_detail->avg_rating);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $rating
                            ? '<i class="fas fa-star"></i>'
                            : '<i class="far fa-star"></i>';
                    }
                    ?>
                    <span>
                        <?= number_format($movie_detail->avg_rating, 1) ?> / 5
                    </span>
                </div>

                <!-- Description -->
                <p class="description">
                    <?= $movie_detail->description ?>
                </p>

                <!-- Action buttons -->
                <div class="action-buttons">
                    <button class="btn watch-btn">▶ Watch Now</button>
                    <form method="POST"
                        action="?page=user_site/movie_detail&movie_id=<?php echo $movie_detail->movie_id ?>">
                        <?php
                        if (addedWatchlist($movie_detail->movie_id)) {
                            ?>
                            <button class="btn btn-success" disabled>
                                ✔ Already in Watchlist
                            </button>
                        <?php } else { ?>
                            <button class="btn wishlist-btn" type="submit" name="add_watchlist">
                                + Watchlist
                            </button>
                        <?php } ?>

                    </form>

                </div>

                <!-- Additional info cards -->
                <div class="movie-meta-cards">
                    <div class="meta-card">
                        <span class="meta-title">Genres</span>
                        <span class="meta-value">
                            <?= $movie_detail->genres ?: 'N/A' ?>
                        </span>
                    </div>
                    <div class="meta-card">
                        <span class="meta-title">Language</span>
                        <span class="meta-value">
                            <?= $movie_detail->language_title ?>
                        </span>
                    </div>
                    <div class="meta-card">
                        <span class="meta-title">Duration</span>
                        <span class="meta-value">
                            <?= $movie_detail->duration ?> min
                        </span>
                    </div>
                    <div class="meta-card">
                        <span class="meta-title">Release Year</span>
                        <span class="meta-value">
                            <?= date('Y', strtotime($movie_detail->release_date)) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- REVIEWS SECTION -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-6">
                <h3 class="mb-4">Write a Review</h3>

                <!-- Review Form -->
                <form action="./?page=user_site/movie_detail&movie_id=<?php echo $_GET['movie_id']; ?>" method="POST"
                    class="mb-5 ">

                    <div class="mb-3">
                        <label class="form-label">Rating</label>

                        <div id="star-rating" style="font-size: 1.5rem; cursor: pointer;"
                            class="form-control <?php echo empty($rating_err) ? '' : 'is-invalid'; ?>">

                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="<?php echo ($i <= $selectedRating) ? 'fas fa-star text-warning' : 'far fa-star'; ?>"
                                    data-value="<?php echo $i; ?>"></i>
                            <?php endfor; ?>

                        </div>

                        <!-- Set hidden input value -->
                        <input type="hidden" name="rating" id="rating-value" value="<?php echo $selectedRating; ?>"
                            required>

                        <div class="invalid-feedback"><?php echo $rating_err; ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="review_text" class="form-label">Your Review</label>
                        <textarea id="review_text" name="review_text"
                            class="form-control <?php echo empty($review_text_err) && empty($noChangeErr) ? '' : 'is-invalid'; ?>" rows="5"
                            placeholder="Write your review here..."
                            required><?php echo $reviewedMovie == null ? '' : $reviewedMovie->review_text; ?></textarea>
                        <div class="invalid-feedback"> <?php  if (!empty($review_text_err)) { echo $review_text_err; } elseif (!empty($noChangeErr)) { echo $noChangeErr; }?></div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $reviewedMovie == null ? 'Submit' : 'Edit'; ?>
                        </button>
                    </div>

                </form>

                <h3>Reviews</h3>

                <?php
                $movie_review = getMovieReviewById($movie_id);
                $count = 0;
                if ($movie_review !== null):
                    while ($review = $movie_review->fetch_object()):
                        ?>
                        <div class="review-box mb-3 p-3 border rounded bg-light">

                            <!-- Username + Date -->
                            <div class="d-flex justify-content-between">
                                <strong>
                                    <?= $review->username ?>
                                </strong>
                                <small class="text-muted">
                                    <?= date('M d, Y', strtotime($review->created_at)) ?>
                                </small>
                            </div>

                            <!-- Stars + Number -->
                            <div class="mt-1">
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    echo $i <= $review->rating
                                        ? '<i class="fas fa-star text-warning"></i>'
                                        : '<i class="far fa-star text-warning"></i>';
                                }
                                ?>
                                <span class="ms-2 text-muted">
                                    <?= number_format($review->rating, 1) ?> / 5
                                </span>
                            </div>

                            <!-- Review Text -->
                            <p class="mt-2 mb-0">
                                <?= $review->review_text ?>
                            </p>

                        </div>
                        <?php
                        $count++;
                    endwhile;
                else:
                    ?>
                    <!-- No Reviews -->
                    <div class="text-center p-4 mb-5 border rounded bg-light">
                        <i class="far fa-comment-dots fa-2x text-muted mb-2"></i>
                        <?php if ($count == 0 && loggedInUser() && $reviewedMovie !== null) {
                            echo '<small class="text-muted">You are the first person to review this movie 🎬</small>';
                        } else {
                            echo '<p class="mb-1 text-muted">No reviews yet</p>
                            <small class="text-muted">Be the first to review this movie 🎬</small>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-6">
                <div class="similar-movies-section">
                    <h3>More Like This</h3>
                    <div class="similar-movies-vertical mt-4">
                        <?php
                        $similar_movies = getMoviesByCurrentMovieGenres($_GET['movie_id']);
                        if ($similar_movies && $similar_movies->num_rows > 0):
                            while ($movie = $similar_movies->fetch_object()): ?>
                                <div class="similar-movie-card">
                                    <a href="./?page=user_site/movie_detail&movie_id=<?= $movie->movie_id ?>">
                                        <img src="<?= $movie->poster ?>" alt="<?= htmlspecialchars($movie->title) ?>">
                                    </a>
                                    <p class="movie-title"><?= htmlspecialchars($movie->title) ?></p>
                                    <div class="movie-rating">⭐ <?= number_format($movie->avg_rating, 1) ?></div>
                                </div>
                            <?php endwhile;
                        else: ?>
                            <p class="no-similar">No similar movies found. Check out latest movies below!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>





<script>
    // Get stars and hidden input
    const stars = document.querySelectorAll("#star-rating i");
    const ratingInput = document.getElementById("rating-value");

    stars.forEach((star, index) => {
        // Highlight stars on hover
        star.addEventListener("mouseover", () => {
            highlightStars(index + 1);
        });

        // Reset stars when mouse leaves
        star.addEventListener("mouseout", () => {
            highlightStars(ratingInput.value || 0);
        });

        // Set rating on click
        star.addEventListener("click", () => {
            ratingInput.value = index + 1;
            highlightStars(index + 1);
        });
    });

    function highlightStars(rating) {
        stars.forEach((star, i) => {
            if (i < rating) {
                star.classList.remove("far");
                star.classList.add("fas", "text-warning");
            } else {
                star.classList.remove("fas", "text-warning");
                star.classList.add("far");
            }
        });
    }
</script>