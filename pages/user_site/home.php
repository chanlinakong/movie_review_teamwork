<main>
    <div class="container px-1 mb-5">
        <section id="popular_now">
            <div class="mb-4 mt-5 d-flex justify-content-between align-items-center">
                <h2>
                    Popular NOW
                </h2>
                <div>
                    <button class="scroll-btn me-2" onclick="scrollProducts(-1,'popular_now_container')"><i
                            class="fas fa-chevron-left"></i></button>
                    <button class="scroll-btn" onclick="scrollProducts(1,'popular_now_container')"><i
                            class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div id="popular_now_container">
                <?php
                $trending_movie = getTrendingMovie();
                while ($row = $trending_movie->fetch_object()) {
                ?>
                    <div class="movie-card border-0">
                        <div class="card border-0 shadow-none bg-transparent">
                            <div class="card-img-container position-relative">
                                <a href="<?php echo $bashUrl . '?page=user_site/movie_detail&movie_id=' . $row->movie_id; ?>"
                                    class="movie-img" style="background-image: url('<?php echo $row->poster; ?>');">
                                </a>

                            </div>
                            <div class="movie-details movie-detail px-2 py-2">
                                <span class="movie-title"><?= $row->title; ?></span>
                                <div class="d-flex justify-content-between">
                                    <span>
                                        <?= date('Y', strtotime($row->release_date)) ?>
                                    </span>
                                    <div>
                                        <i class="fas fa-star <?= $row->avg_rating > 0 ? 'text-warning' : 'text-muted' ?>"></i>
                                        <span class="ms-1 <?= $row->avg_rating > 0 ? '' : 'text-muted' ?>">
                                            <?= $row->avg_rating > 0 ? number_format($row->avg_rating, 1) : 'No rating' ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
        <section id="highest_rate" class="mt-3">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h2>
                    Highest Rate
                </h2>
                <div>
                    <button class="scroll-btn me-2" onclick="scrollProducts(-1,'highest_rate_container')"><i
                            class="fas fa-chevron-left"></i></button>
                    <button class="scroll-btn" onclick="scrollProducts(1,'highest_rate_container')"><i
                            class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div id="highest_rate_container">
                <?php
                $movies = getHighestRatedMovies();
                while ($row = $movies->fetch_object()) {
                ?>
                    <div class="movie-card border-0">
                        <div class="card border-0 shadow-none bg-transparent">
                            <div class="card-img-container position-relative">
                                <a href="<?php echo $bashUrl . '?page=user_site/movie_detail&movie_id=' . $row->movie_id; ?>"
                                    class="movie-img" style="background-image: url('<?= $row->poster ?>');"></a>
                            </div>

                            <div class="movie-details px-2 py-2">
                                <span class="movie-title">
                                    <?= $row->title ?>
                                </span>

                                <div class="d-flex justify-content-between">
                                    <span>
                                        <?= date('Y', strtotime($row->release_date)) ?>
                                    </span>
                                    <div>
                                        <span>
                                            <?php
                                            echo '<i class="fas fa-star text-warning"></i>';
                                            ?>
                                        </span>
                                        <span class="ms-1 rating-text">
                                            <?= number_format($row->avg_rating, 1) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
        <section id="new_release" class="mt-5">
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h2>
                    New Release
                </h2>
                <div>
                    <button class="scroll-btn me-2" onclick="scrollProducts(-1,'new_release_container')"><i
                            class="fas fa-chevron-left"></i></button>
                    <button class="scroll-btn" onclick="scrollProducts(1,'new_release_container')"><i
                            class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <div id="new_release_container">
                <?php
                $new_movies = getNewReleaseMovies();
                while ($row = $new_movies->fetch_object()) {
                ?>
                    <div class="movie-card border-0">
                        <div class="card border-0 shadow-none bg-transparent">
                            <div class="card-img-container position-relative">
                                <a href="<?php echo $bashUrl . '?page=user_site/movie_detail&movie_id=' . $row->movie_id; ?>"
                                    class="movie-img" style="background-image: url('<?= $row->poster ?>');"></a>
                                <span class="badge-new">NEW</span>
                            </div>

                            <div class="movie-details px-2 py-2">
                                <span class="movie-title">
                                    <?= $row->title ?>
                                </span>
                                <div class="d-flex justify-content-between">
                                    <span>
                                        <?= date('Y', strtotime($row->release_date)) ?>
                                    </span>
                                    <div>
                                        <i
                                            class="<?= $row->avg_rating > 0 ? 'fas fa-star text-warning' : 'far fa-star text-muted' ?>"></i>
                                        <span class="ms-1 <?= $row->avg_rating > 0 ? '' : 'text-muted' ?>">
                                            <?= $row->avg_rating > 0 ? number_format($row->avg_rating, 1) : 'No rating' ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>
</main>

<script>
    function scrollProducts(direction, eleID) {
        const container = document.getElementById(eleID);
        const scrollAmount = 300 * direction;
        container.scrollLeft += scrollAmount;
    }
</script>