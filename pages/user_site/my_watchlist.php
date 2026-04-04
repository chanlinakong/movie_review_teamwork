<div class="watchlist-page container py-4">
    <h2 class="page-title">My Watchlist</h2>

    <div class="watchlist-grid">
        <?php
        $watchlist = getUserWatchlist($_SESSION['user_id']);
        if ($watchlist && $watchlist->num_rows > 0):
            while ($movie = $watchlist->fetch_object()): ?>
                <div class="watchlist-card">
                    <a href="./?page=user_site/movie_detail&movie_id=<?= $movie->movie_id ?>">
                        <img src="<?= $movie->poster ?>" alt="<?= htmlspecialchars($movie->title) ?>">
                    </a>
                    <div class="watchlist-info">
                        <h4><?= htmlspecialchars($movie->title) ?></h4>
                        <p class="rating">⭐ <?= number_format($movie->avg_rating, 1) ?> / 5</p>
                        <p class="details"><?= date('Y', strtotime($movie->release_date)) ?> • <?= $movie->duration ?> min •
                            <?= $movie->language_title ?>
                        </p>
                        <div class="watchlist-actions">
                            <form method="POST" action="">
                                <input type="hidden" name="movie_id" value="<?= $movie->movie_id ?>">
                                <!-- <button type="submit" name="remove_watchlist" class="btn-remove">Remove</button> -->
                                <button href="./?page=user_site/delete_my_watchlist&id=<?= $movie->movie_id ?>"
                                    class="btn-remove">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <div style="position: relative; height: 50vh; width: 80vw;">
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">

                    <!-- Icon -->
                    <div class="mb-3">
                        <i class="bi bi-film" style="font-size: 3rem; color: #adb5bd;"></i>
                    </div>

                    <!-- Heading -->
                    <h4 class="fw-bold">Your Watchlist is Empty</h4>

                    <!-- Message -->
                    <p class="text-muted mb-4">
                        Start adding movies you love and build your personal collection 🎬
                    </p>

                    <!-- Button -->
                    <a href="?page=user_site/movies" class="btn btn-primary px-4 py-2 rounded-3">
                        Browse Movies
                    </a>

                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
    $(document).ready(function () {
        $('.btn-remove').click(function (e) {
            e.preventDefault();
            Swal.fire({
                title: "Delete this watchlist?",
                text: "Once deleted, you won't be able to recover this watchlist.",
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