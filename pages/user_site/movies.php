<?php
$genre = $_GET['genre'] ?? 'all';
$sort = $_GET['sort'] ?? 'latest';
$search = $_GET['search'] ?? '';

$movies = getMovies($genre, $sort, $search);
$genres = getGenres();
?>
<div class="container movies-page">

    <h2>Browse Movies</h2>

    <!-- 🔍 SEARCH -->
    <form method="GET" class="filters">
        <input type="hidden" name="page" value="user_site/movies">
        <input type="hidden" name="genre" value="<?= $genre ?>">
        <input type="hidden" name="sort" value="<?= $sort ?>">

        <input type="text" name="search" placeholder="Search movies..."
               value="<?= htmlspecialchars($search) ?>" class="search-box w-50">

        <button type="submit">Search</button>
    </form>

    <!-- 🎯 GENRES -->
    <div class="genre-filter">
        <a href="?page=user_site/movies&genre=all&sort=<?= $sort ?>&search=<?= urlencode($search) ?>"
           class="genre-btn <?= $genre=='all'?'active':'' ?>">All</a>

        <?php while($g = $genres->fetch_object()) { ?>
            <a href="?page=user_site/movies&genre=<?= $g->genre_id ?>&sort=<?= $sort ?>&search=<?= urlencode($search) ?>"
               class="genre-btn <?= $genre==$g->genre_id?'active':'' ?>">
               <?= $g->genre_title ?>
            </a>
        <?php } ?>
    </div>

    <!-- ⭐ SORT -->
    <select onchange="location = this.value;" class="sort-select">
        <option value="?page=user_site/movies&genre=<?= $genre ?>&sort=latest&search=<?= urlencode($search) ?>"
            <?= $sort=='latest'?'selected':'' ?>>Latest</option>

        <option value="?page=user_site/movies&genre=<?= $genre ?>&sort=rating&search=<?= urlencode($search) ?>"
            <?= $sort=='rating'?'selected':'' ?>>Top Rated</option>

        <option value="?page=user_site/movies&genre=<?= $genre ?>&sort=oldest&search=<?= urlencode($search) ?>"
            <?= $sort=='oldest'?'selected':'' ?>>Oldest</option>
    </select>

    <!-- 🎬 MOVIE GRID -->
    <div class="movie-grid">
        <?php if ($movies->num_rows > 0): ?>
            <?php while($movie = $movies->fetch_object()) { ?>
                <div class="movie-card-movies">

                    <div class="movie-poster">
                        <img src="<?= $movie->poster ?>" alt="<?= $movie->title ?>">

                        <div class="overlay">
                            <a href="./?page=user_site/movie_detail&movie_id=<?= $movie->movie_id ?>">View</a>
                        </div>
                    </div>

                    <div class="movie-info-movies">
                        <h5><?= $movie->title ?></h5>
                        <div class="rating-movies">
                            ⭐ <?= number_format($movie->avg_rating, 1) ?>
                        </div>
                    </div>

                </div>
            <?php } ?>
        <?php else: ?>
            <p>No movies found.</p>
        <?php endif; ?>
    </div>

</div>

<script>
    const buttons = document.querySelectorAll(".genre-btn");
    const cards = document.querySelectorAll(".movie-card");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {

            // Active UI
            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const genre = btn.dataset.genre;

            cards.forEach(card => {
                if (genre === "all" || card.dataset.genre.includes(genre)) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });
</script>