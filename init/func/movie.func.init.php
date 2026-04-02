<?php
function getTrendingMovie()
{
    global $db;

    $query = $db->prepare("
        SELECT m.movie_id, m.title, m.release_date, m.poster,
               IFNULL(AVG(r.rating), 0) AS avg_rating
        FROM tbl_movies m
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        GROUP BY m.movie_id
        ORDER BY m.view DESC
        LIMIT 10
    ");

    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows) {
        return $result;
    }
    return null;
}
function getNewReleaseMovies()
{
    global $db;

    $query = $db->prepare("
        SELECT m.movie_id, m.title, m.release_date, m.poster,
               IFNULL(AVG(r.rating), 0) AS avg_rating
        FROM tbl_movies m
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        GROUP BY m.movie_id
        ORDER BY m.movie_id DESC
        LIMIT 7
    ");

    $query->execute();
    return $query->get_result();
}
function getHighestRatedMovies()
{
    global $db;

    $query = $db->prepare("
        SELECT m.movie_id, m.title, m.poster, m.release_date,
               IFNULL(AVG(r.rating), 0) AS avg_rating
        FROM tbl_movies m JOIN tbl_reviews r ON m.movie_id = r.movie_id
        GROUP BY m.movie_id
        ORDER BY avg_rating DESC
        LIMIT 10
    ");

    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows) {
        return $result;
    }
    return null;
}

function getMovieDetailById($movie_id)
{
    global $db;
    $query = $db->prepare("
       SELECT 
        m.movie_id,
        m.title, 
        m.release_date, 
        m.duration, 
        m.description, 
        m.poster, 
        l.language_title,
        IFNULL(AVG(r.rating), 0) AS avg_rating,
        GROUP_CONCAT(DISTINCT g.genre_title ORDER BY g.genre_title SEPARATOR ', ') AS genres
        FROM tbl_movies m
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        JOIN tbl_languages l ON m.language_id = l.language_id
        JOIN tbl_movies_genres mg ON m.movie_id = mg.movie_id
        JOIN tbl_genres g ON g.genre_id = mg.genre_id
        WHERE m.movie_id = ?
        GROUP BY m.movie_id;
    ");

    $query->bind_param("i", $movie_id);
    $query->execute();

    $result = $query->get_result();

    if ($result->num_rows > 0) {
        return $result->fetch_object();
    }

    return null;
}

function getMovieReviewById($movie_id)
{
    global $db;
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
    }else{
        $user_id = 0;
    }
    $query = $db->prepare("SELECT u.username, created_at, review_text, rating FROM tbl_reviews r 
                            JOIN tbl_users u ON r.user_id = u.user_id
                            WHERE movie_id=? AND u.user_id<>? ORDER BY review_id DESC");
    $query->bind_param("ii", $movie_id,$user_id);
    $query->execute();

    $result = $query->get_result();

    if ($result->num_rows > 0) {
        return $result;
    }

    return null;
}
function getMovieReviewByReviewId($review_id)
{
    global $db;
    $query = $db->prepare("SELECT m.title,u.username, created_at, review_text, rating FROM tbl_reviews r 
                            JOIN tbl_users u ON r.user_id = u.user_id
                            JOIN tbl_movies m ON r.movie_id = m.movie_id
                            WHERE review_id=?");
    $query->bind_param("i", $review_id);
    $query->execute();

    $result = $query->get_result();

    if ($result->num_rows > 0) {
        return $result;
    }

    return null;
}

function readReview($review_id)
{
    global $db;
    $query = $db->prepare("SELECT * FROM tbl_reviews WHERE review_id=?");
    $query->bind_param("i", $review_id);
    $query->execute();
    if ($db->affected_rows) {
        return true;
    }
    return null;
}

function createReview($user_id, $movie_id, $rating, $review_text)
{
    global $db;
    $query = $db->prepare("INSERT INTO tbl_reviews (rating, review_text, movie_id, user_id) VALUES (?,?,?,?)");
    $query->bind_param("isii", $rating, $review_text, $movie_id, $user_id);
    $query->execute();

    if ($db->affected_rows) {
        return true;
    }
    return false;
}

function updateReview($review_id, $rating, $review_text)
{
    global $db;

    $query = $db->prepare("
        UPDATE tbl_reviews 
        SET rating = ?, 
        review_text = ?, 
        created_at = NOW() 
        WHERE review_id = ?
    ");

    $query->bind_param("isi", $rating, $review_text, $review_id);
    $query->execute();

    if ($db->affected_rows > 0) {
        return true;
    }
    return false;
}

function deleteReview($review_id)
{
    global $db;
    $query = $db->prepare("DELETE FROM tbl_reviews WHERE review_id=?");
    $query->bind_param("i", $review_id);
    $query->execute();
    if ($db->affected_rows) {
        return true;
    }
    return false;
}

function getMovieReviewByUserId($user_id)
{
    global $db;

    $query = $db->prepare("
        SELECT 
        r.review_id,
        r.movie_id,
        m.title, 
        m.poster, 
        u.username, 
        r.created_at, 
        r.review_text, 
        r.rating 
        FROM tbl_reviews r 
        JOIN tbl_users u ON r.user_id = u.user_id
        JOIN tbl_movies m ON m.movie_id = r.movie_id
        WHERE r.user_id = ?
        ORDER BY r.review_id DESC
    ");

    $query->bind_param("i", $user_id);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows > 0) {
        return $result;
    }

    return null;
}
function getMovies($genre_id = null, $sort = 'latest', $search = '')
{
    global $db;

    $sql = "
        SELECT 
            m.movie_id,
            m.title,
            m.poster,
            m.release_date,
            IFNULL(AVG(r.rating), 0) AS avg_rating,
            GROUP_CONCAT(DISTINCT mg.genre_id) AS genre_ids
        FROM tbl_movies m
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        LEFT JOIN tbl_movies_genres mg ON m.movie_id = mg.movie_id
        WHERE 1
    ";

    $params = [];
    $types = "";

    // 🔍 Search
    if (!empty($search)) {
        $sql .= " AND m.title LIKE ?";
        $params[] = "%$search%";
        $types .= "s";
    }

    // 🎯 Genre filter
    if ($genre_id && $genre_id != 'all') {
        $sql .= " AND m.movie_id IN (
            SELECT movie_id FROM tbl_movies_genres WHERE genre_id = ?
        )";
        $params[] = $genre_id;
        $types .= "i";
    }

    $sql .= " GROUP BY m.movie_id ";

    // ⭐ Sorting
    switch ($sort) {
        case 'rating':
            $sql .= " ORDER BY avg_rating DESC ";
            break;
        case 'oldest':
            $sql .= " ORDER BY m.release_date ASC ";
            break;
        default:
            $sql .= " ORDER BY m.release_date DESC ";
    }

    $stmt = $db->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    return $stmt->get_result();
}
function getGenres()
{
    global $db;
    $result = $db->query("SELECT * FROM tbl_genres ORDER BY genre_title ASC");
    return $result;
}
function getUserReviewdMovie($movie_id, $user_id)
{
    global $db;
    $query = $db->prepare("SELECT * FROM tbl_reviews WHERE movie_id=? and user_id=?");
    $query->bind_param("ii", $movie_id, $user_id);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_object();
    }

    return null;
}


function getMoviesByCurrentMovieGenres($current_movie_id, $limit = 12) {
    global $db;

    // Step 1: Get genres of the current movie
    $genre_sql = "
        SELECT genre_id
        FROM tbl_movies_genres
        WHERE movie_id = ?
    ";
    $stmt = $db->prepare($genre_sql);
    $stmt->bind_param("i", $current_movie_id);
    $stmt->execute();
    $genre_result = $stmt->get_result();

    $genre_ids = [];
    while ($row = $genre_result->fetch_assoc()) {
        $genre_ids[] = $row['genre_id'];
    }

    // If no genres found, return fallback (latest movies)
    if (empty($genre_ids)) {
        $fallback_sql = "
            SELECT m.movie_id, m.title, m.poster, IFNULL(AVG(r.rating),0) AS avg_rating
            FROM tbl_movies m
            LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
            WHERE m.movie_id != ?
            GROUP BY m.movie_id
            ORDER BY m.release_date DESC
            LIMIT ?
        ";
        $stmt = $db->prepare($fallback_sql);
        $stmt->bind_param("ii", $current_movie_id, $limit);
        $stmt->execute();
        return $stmt->get_result();
    }

    // Step 2: Get other movies with same genres
    // Build placeholders for prepared statement
    $placeholders = implode(',', array_fill(0, count($genre_ids), '?'));

    // Prepare types for bind_param
    $types = str_repeat('i', count($genre_ids)) . 'ii'; // genres + exclude + limit

    $sql = "
        SELECT m.movie_id, m.title, m.poster, IFNULL(AVG(r.rating),0) AS avg_rating
        FROM tbl_movies m
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        LEFT JOIN tbl_movies_genres mg ON m.movie_id = mg.movie_id
        WHERE mg.genre_id IN ($placeholders)
          AND m.movie_id != ?
        GROUP BY m.movie_id
        ORDER BY RAND()
        LIMIT ?
    ";

    $stmt = $db->prepare($sql);

    // Merge params: genre_ids + exclude_movie_id + limit
    $params = array_merge($genre_ids, [$current_movie_id, $limit]);

    // Bind params dynamically
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    return $stmt->get_result();
}
function getUserWatchlist($user_id) {
    global $db;
    $stmt = $db->prepare("
        SELECT m.movie_id, m.title, m.poster, m.release_date, m.duration, m.description,
               l.language_title,
               IFNULL(AVG(r.rating), 0) AS avg_rating
        FROM tbl_watchlist w
        JOIN tbl_movies m ON w.movie_id = m.movie_id
        JOIN tbl_languages l ON m.language_id = l.language_id
        LEFT JOIN tbl_reviews r ON m.movie_id = r.movie_id
        WHERE w.user_id = ?
        GROUP BY m.movie_id
        ORDER BY w.added_at DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}
function addToWatchlist($user_id, $movie_id) {
    global $db;
    $stmt = $db->prepare("INSERT IGNORE INTO tbl_watchlist(user_id, movie_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $movie_id);
    return $stmt->execute();
}
function removeFromWatchlist($user_id, $movie_id) {
    global $db;
    $stmt = $db->prepare("DELETE FROM tbl_watchlist WHERE user_id = ? AND movie_id = ?");
    $stmt->bind_param("ii", $user_id, $movie_id);
    return $stmt->execute();
}


?>