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
    } else {
        $user_id = 0;
    }
    $query = $db->prepare("SELECT u.username, created_at, review_text, rating FROM tbl_reviews r 
                            JOIN tbl_users u ON r.user_id = u.user_id
                            WHERE movie_id=? AND u.user_id<>? ORDER BY review_id DESC");
    $query->bind_param("ii", $movie_id, $user_id);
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
function getAdminReviews($sort = 'latest')
{
    global $db;
    
    switch ($sort) {
        case 'movie':
            $order_by = "m.title ASC, r.created_at DESC";
            break;
        case 'rating':
            $order_by = "r.rating DESC, r.created_at DESC";
            break;
        case 'latest':
        default:
            $order_by = "r.created_at DESC";
            break;
    }
    $sql = "SELECT r.review_id, r.rating, r.review_text, r.created_at, 
                   m.title, m.poster, u.username 
            FROM tbl_reviews r
            JOIN tbl_movies m ON r.movie_id = m.movie_id
            JOIN tbl_users u ON r.user_id = u.user_id
            ORDER BY $order_by";
    
    return $db->query($sql);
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
        WHERE 1 ";

    $params = [];
    $types = "";

    if (!empty($search)) {
        $sql .= " AND m.title LIKE ?";
        $params[] = "%$search%";
        $types .= "s";
    }

    if ($genre_id && $genre_id != 'all') {
        $sql .= " AND m.movie_id IN (
            SELECT movie_id FROM tbl_movies_genres WHERE genre_id = ?
        )";
        $params[] = $genre_id;
        $types .= "i";
    }

    $sql .= " GROUP BY m.movie_id ";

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


function getMoviesByCurrentMovieGenres($current_movie_id, $limit = 12)
{
    global $db;

    $genre_sql = "
        SELECT genre_id
        FROM tbl_movies_genres
        WHERE movie_id = ?
    ";
    $query = $db->prepare($genre_sql);
    $query->bind_param("i", $current_movie_id);
    $query->execute();
    $genre_result = $query->get_result();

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
        $query = $db->prepare($fallback_sql);
        $query->bind_param("ii", $current_movie_id, $limit);
        $query->execute();
        return $query->get_result();
    }

    //Get other movies with same genres
    $placeholders = implode(',', array_fill(0, count($genre_ids), '?'));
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

    $query = $db->prepare($sql);

    //genre_ids + exclude_movie_id + limit
    $params = array_merge($genre_ids, [$current_movie_id, $limit]);

    $query->bind_param($types, ...$params);
    $query->execute();
    return $query->get_result();
}
function getUserWatchlist($user_id)
{
    global $db;
    $query  = $db->prepare("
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
    $query->bind_param("i", $user_id);
    $query->execute();
    return $query ->get_result();
}
function addToWatchlist($user_id, $movie_id)
{
    global $db;
    $query  = $db->prepare("INSERT IGNORE INTO tbl_watchlist(user_id, movie_id) VALUES (?, ?)");
    $query->bind_param("ii", $user_id, $movie_id);
    return $query->execute();
}
function removeFromWatchlist($user_id, $movie_id)
{
    global $db;
    $query  = $db->prepare("DELETE FROM tbl_watchlist WHERE user_id = ? AND movie_id = ?");
    $query->bind_param("ii", $user_id, $movie_id);
    $query->execute();
    if($db->affected_rows){
        return true;
    }
    return false;
}

function addedWatchlist($movie_id)
{
    $user_id = 0;
    if(isset($_SESSION["user_id"])){
        $user_id = $_SESSION["user_id"];
    }

    global $db;
    $query = $db->prepare("SELECT * FROM tbl_watchlist WHERE user_id=? AND movie_id=?");
    $query->bind_param("ii", $user_id, $movie_id);
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows > 0) {
        return true;
    }

    return null;
}

function getMovielist($sort = 'latest') {
    global $db;
    
    // Logic to determine the ORDER BY clause
    switch ($sort) {
        case 'title':
            $order_by = "title ASC";
            break;
        case 'latest':
        default:
            $order_by = "movie_id DESC"; // Higher ID usually means recently added
            break;
    }

    $sql = "SELECT * FROM tbl_movies ORDER BY $order_by";
    return $db->query($sql);
}
function getMovie($id) {
    global $db;
    $id = (int)$id;

    $result = $db->query("SELECT * FROM tbl_movies WHERE movie_id = $id");

    return $result->fetch_object();
}
function deleteMovie($id) {
    global $db;
    $id = (int)$id;

    return $db->query("DELETE FROM tbl_movies WHERE movie_id = $id");
}
function addMovie($title, $date, $duration, $desc, $poster, $lang) {
    global $db;

    $title = $db->real_escape_string($title);
    $date = $db->real_escape_string($date);
    $duration = (int)$duration;
    $desc = $db->real_escape_string($desc);
    $poster = $db->real_escape_string($poster);
    $lang = (int)$lang;

    $sql = "
        INSERT INTO tbl_movies 
        (title, release_date, duration, description, poster, language_id, view)
        VALUES 
        ('$title', '$date', $duration, '$desc', '$poster', $lang, 0)
    ";

    if ($db->query($sql)) {
        return $db->insert_id;
    } else {
        return false;
    }
}
function uploadPoster($file) {
    if (empty($file['name'])) {
        return null;
    }
    $targetDir = "./assets/images/movie_images/";
    
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true); 
    }

    $filename = 'poster_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $targetFilePath = $targetDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        // Return the path starting from ./assets so the <img> tags can find it
        return $targetFilePath; 
    }

    return null;
}
function updateMovie($id, $title, $date, $duration, $desc, $poster, $lang) {
    global $db;

    $id = (int)$id;
    $title = $db->real_escape_string($title);
    $date = $db->real_escape_string($date);
    $duration = (int)$duration;
    $desc = $db->real_escape_string($desc);
    $poster = $db->real_escape_string($poster);
    $lang = (int)$lang;

    return $db->query("
        UPDATE tbl_movies SET
            title = '$title',
            release_date = '$date',
            duration = $duration,
            description = '$desc',
            poster = '$poster',
            language_id = $lang
        WHERE movie_id = $id
    ");
}
function getLanguages() {
    global $db;
    return $db->query("SELECT * FROM tbl_languages");
}
// function addNewLanguage($title) {
//     global $db;
//     $title = $db->real_escape_string($title);
    
//     // Check if exists first
//     $check = $db->query("SELECT language_id FROM tbl_languages WHERE language_title = '$title'");
//     if ($check->num_rows > 0) {
//         $row = $check->fetch_object();
//         return $row->language_id;
//     }

//     // Insert new
//     $db->query("INSERT INTO tbl_languages (language_title) VALUES ('$title')");
//     return $db->insert_id;
// }
function addNewLanguage($title) {
    global $db;
    $title = $db->real_escape_string($title);
    
    $check = $db->query("SELECT language_id FROM tbl_languages WHERE language_title = '$title' LIMIT 1");
    if ($check && $check->num_rows > 0) {
        return $check->fetch_object()->language_id;
    }

    $db->query("INSERT INTO tbl_languages (language_title) VALUES ('$title')");
    return $db->insert_id; 
}

function getMovieGenreIds($movie_id) {
    global $db;
    $result = $db->query("SELECT genre_id FROM tbl_movies_genres WHERE movie_id = " . (int)$movie_id);
    $ids = [];
    while($row = $result->fetch_assoc()) { $ids[] = $row['genre_id']; }
    return $ids;
}

function setMovieGenres($movie_id, $genre_ids = []) {
    global $db;
    $movie_id = (int)$movie_id;

    $db->query("DELETE FROM tbl_movies_genres WHERE movie_id = $movie_id");

    if (!empty($genre_ids)) {
        $stmt = $db->prepare("INSERT INTO tbl_movies_genres (movie_id, genre_id) VALUES (?, ?)");
        foreach ($genre_ids as $g_id) {
            $g_id = (int)$g_id;
            $stmt->bind_param("ii", $movie_id, $g_id);
            $stmt->execute();
        }
        $stmt->close();
    }
}
?>

