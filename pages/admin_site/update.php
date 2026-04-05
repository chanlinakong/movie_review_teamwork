<?php
$id = $_GET['id'];
$targetMovie = getMovie($id);

if ($targetMovie == null) {
    header("Location: ./?page=admin_site/list");
    exit;
}

// PRE-FILL VALUES
$title = $targetMovie->title;
$date = $targetMovie->release_date;
$duration = $targetMovie->duration;
$desc = $targetMovie->description;
$poster = $targetMovie->poster; // This is the current path in DB
$lang = $targetMovie->language_id;
$current_genres = getMovieGenreIds($id);

$titleErr = $dateErr = $durationErr = $descErr = $posterErr = $langErr = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $date = trim($_POST['date']);
    $duration = trim($_POST['duration']);
    $desc = trim($_POST['desc']);
    $lang = $_POST['lang'];
    $newLangName = trim($_POST['new_language'] ?? '');
    $selected_genres = $_POST['genres'] ?? [];

    // VALIDATION
    if (empty($title)) $titleErr = "Please input title!";
    if (empty($date)) $dateErr = "Please select date!";
    if (empty($duration)) $durationErr = "Please input duration!";
    if (empty($desc)) $descErr = "Please input description!";

    // POSTER UPLOAD LOGIC
    if (!empty($_FILES['posterUpload']['name'])) {
        $new_path = uploadPoster($_FILES['posterUpload']);
        if ($new_path) {
            $poster = $new_path; // Use the new file path
        } else {
            $posterErr = "Failed to upload new poster.";
        }
    }
    // Note: If no new file is uploaded, $poster remains the original value from the top.

    // LANGUAGE LOGIC
    if (!empty($newLangName)) {
        $lang = addNewLanguage($newLangName);
    } elseif ($lang === "ADD_NEW") {
        $langErr = "Please enter the name for the new language!";
    }

    if (empty($lang)) $langErr = "Please select a language!";

    if (updateMovie($id, $title, $date, $duration, $desc, $poster, $lang)) {
        setMovieGenres($id, $selected_genres);
         $current_genres = getMovieGenreIds($id);
    }

    if (empty($titleErr) && empty($dateErr) && empty($durationErr) && empty($descErr) && empty($posterErr) && empty($langErr)) {
        try {
            if (updateMovie($id, $title, $date, $duration, $desc, $poster, $lang)) {
                echo '<div class="alert alert-success">Movie updated successfully! <a href="./?page=admin_site/list"> Movie List</a> </div> ';
                $targetMovie = getMovie($id); // Refresh data
            } else {
                echo '<div class="alert alert-danger">Failed to update movie!</div>';
            }
        } catch (\Throwable $th) {
            echo '<div class="alert alert-danger">' . $th->getMessage() . '</div>';
        }
    }
}

$languages = getLanguages();
?>

<form method="post" action="./?page=admin_site/update&id=<?= $id ?>" class="col-md-10 col-lg-6 mx-auto mt-4" enctype="multipart/form-data">
    <div class="container text-center mb-4">
        <h3>Update Movie</h3>
    </div>

    <div class="d-flex flex-column align-items-center mb-4">
        <input name="posterUpload" type="file" id="posterUpload" hidden accept="image/*" onchange="previewImage(this)">
        <label role="button" for="posterUpload">
            <img id="posterPreview" src="<?= $poster ?>" class="rounded img-thumbnail" 
                 style="width: 180px; height: 270px; object-fit: cover; border: 2px solid #ddd; padding: 5px;">
        </label>
        <p class="text-muted small mt-2">Click image to change poster</p>
        <?php if ($posterErr): ?>
            <div class="text-danger small"><?= $posterErr ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="<?= $title ?>" type="text" class="form-control <?= $titleErr ? 'is-invalid' : '' ?>">
        <div class="invalid-feedback"><?= $titleErr ?></div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Release Date</label>
            <input name="date" value="<?= $date ?>" type="date" class="form-control <?= $dateErr ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $dateErr ?></div>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Duration (mins)</label>
            <input name="duration" value="<?= $duration ?>" type="number" class="form-control <?= $durationErr ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $durationErr ?></div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="desc" rows="4" class="form-control <?= $descErr ? 'is-invalid' : '' ?>"><?= $desc ?></textarea>
        <div class="invalid-feedback"><?= $descErr ?></div>
    </div>
    <div class="mb-3">
    <label class="form-label">Genres</label>
    <div class="d-flex flex-wrap gap-3 p-3 rounded genre-container">
        <?php 
        $all_genres = getGenres(); 
        while($g = $all_genres->fetch_object()): 
        ?>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="genres[]" 
                       value="<?= $g->genre_id ?>" id="genre_<?= $g->genre_id ?>"
                       <?= in_array($g->genre_id, $current_genres) ? 'checked' : '' ?>>
                
                <label class="form-check-label" for="genre_<?= $g->genre_id ?>">
                    <?= $g->genre_title ?>
                </label>
            </div>
        <?php endwhile; ?>
    </div>
</div>        
    <style>
        .placeholder-gray { color: #6c757d !important; }
        .input-group > .form-select, .input-group > .form-control, .input-group > .btn { height: 40px; }
    </style>

    <div class="mb-3">
        <label class="form-label">Language</label>
        <div class="input-group">
            <select name="lang" id="langSelect" class="form-select <?= $langErr ? 'is-invalid' : '' ?>" onchange="handleLanguageChange(this)">
                <option value="" disabled hidden>Select Language</option>
                <?php while ($row = $languages->fetch_object()): ?>
                    <option value="<?= $row->language_id ?>" <?= ($lang == $row->language_id) ? 'selected' : '' ?>>
                        <?= $row->language_title ?>
                    </option>
                <?php endwhile; ?>
                <option value="ADD_NEW" class="text-primary fw-bold">+ Add New Language</option>
            </select>
            <input type="text" name="new_language" id="newLangInput" class="form-control" placeholder="Enter language name..." style="display:none;">
            <button class="btn btn-outline-danger" type="button" id="backBtn" onclick="resetToSelect()" style="display:none;">Cancel</button>
        </div>
        <div class="text-danger small mt-1"><?= $langErr ?></div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-5">
        <a href="./?page=admin_site/list" class="btn btn-outline-secondary px-4">Cancel</a>
        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
    </div>
</form>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('posterPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function handleLanguageChange(selectElement) {
    if (selectElement.value === "ADD_NEW") {
        document.getElementById('langSelect').style.display = 'none';
        document.getElementById('newLangInput').style.display = 'block';
        document.getElementById('backBtn').style.display = 'block';
        document.getElementById('newLangInput').focus();
    }
}

function resetToSelect() {
    document.getElementById('langSelect').style.display = 'block';
    document.getElementById('newLangInput').style.display = 'none';
    document.getElementById('backBtn').style.display = 'none';
    document.getElementById('langSelect').value = "<?= $targetMovie->language_id ?>"; // Revert to original
    document.getElementById('newLangInput').value = "";
}
</script>