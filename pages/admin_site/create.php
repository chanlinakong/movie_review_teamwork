<?php
// Check if a success message was set in the session
$success = false;
if (isset($_SESSION['movie_success'])) {
    $success = true;
    unset($_SESSION['movie_success']); // Clear it so it only shows once
}

$title = $date = $duration = $desc = $poster_path = $language_id = '';
$titleErr = $dateErr = $durationErr = $descErr = $posterErr = $langErr = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title']);
    $date = trim($_POST['date']);
    $duration = trim($_POST['duration']);
    $desc = trim($_POST['desc']);
    $language_id = $_POST['languageInput'] ?? '';
    $newLangName = trim($_POST['new_language'] ?? '');
    $selected_genres = $_POST['genres'] ?? [];

    // Validation
    if (empty($title)) $titleErr = "Title is required";
    if (empty($date)) $dateErr = "Date is required";

    // IMAGE UPLOAD LOGIC
    if (!empty($_FILES['posterUpload']['name'])) {
        // Use the function from movie.func.init.php
        $poster_path = uploadPoster($_FILES['posterUpload']);
        if (!$poster_path) {
            $posterErr = "Upload failed. Check folder permissions.";
        }
    } else {
        $posterErr = "Please select an image file.";
    }
    if (empty($titleErr) && empty($dateErr) && empty($posterErr) && !empty($language_id)) {
        // Capture the new movie ID after insertion
        $new_movie_id = addMovie($title, $date, $duration, $desc, $poster_path, $language_id);

        if ($new_movie_id) {
            // NEW: Sync genres to the junction table
            setMovieGenres($new_movie_id, $selected_genres);

            $_SESSION['movie_success'] = true;
            header("Location: ./?page=admin_site/create");
            exit;
        }
    }

    // Language logic
    if ($language_id === "ADD_NEW" && !empty($newLangName)) {
        $language_id = addNewLanguage($newLangName);
    }

    if (empty($titleErr) && empty($dateErr) && empty($posterErr) && !empty($language_id)) {
        if (addMovie($title, $date, $duration, $desc, $poster_path, $language_id)) {
            // SET SESSION AND REDIRECT TO SELF
            $_SESSION['movie_success'] = true;
            header("Location: ./?page=admin_site/create");
            exit;
        }
    }
}
$languages = getLanguages();
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Movie added.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<style>
    .placeholder-gray {
        color: #6c757d !important;
    }

    .input-group>.form-select,
    .input-group>.form-control,
    .input-group>.btn {
        height: 40px;
    }

    #posterPreview {
        width: 180px;
        height: 270px;
        object-fit: cover;
        border: 2px solid #ddd;
        padding: 5px;
        cursor: pointer;
    }
</style>

<form method="post" action="./?page=admin_site/create" class="col-md-10 col-lg-6 mx-auto mt-4" enctype="multipart/form-data">
    <div class="text-center mb-4">
        <h3>Add Movie</h3>
    </div>

    <div class="d-flex flex-column align-items-center mb-4">
        <input name="posterUpload" type="file" id="posterUpload" hidden accept="image/*" onchange="previewImage(this)">

        <label role="button" for="posterUpload">
            <img id="posterPreview" src="./assets/images/emptyposter1.jpg" class="rounded img-thumbnail" alt="Upload Poster">
        </label>
        <p class="text-muted small mt-2">Click image to upload poster</p>
        <?php if ($posterErr): ?>
            <div class="text-danger small"><?= $posterErr ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label>Title</label>
        <input name="title" value="<?= $title ?>" type="text" class="form-control <?= $titleErr ? 'is-invalid' : '' ?>">
        <div class="invalid-feedback"><?= $titleErr ?></div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Release Date</label>
            <input name="date" value="<?= $date ?>" type="date" class="form-control <?= $dateErr ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $dateErr ?></div>
        </div>

        <div class="col-md-6 mb-3">
            <label>Duration (minutes)</label>
            <input name="duration" value="<?= $duration ?>" type="number" class="form-control <?= $durationErr ? 'is-invalid' : '' ?>">
            <div class="invalid-feedback"><?= $durationErr ?></div>
        </div>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="desc" class="form-control <?= $descErr ? 'is-invalid' : '' ?>"><?= $desc ?></textarea>
        <div class="invalid-feedback"><?= $descErr ?></div>
    </div>
    <div class="mb-3">
        <label class="form-label">Genres</label>
        <div class="d-flex flex-wrap gap-3 p-3 rounded genre-container">
            <?php
            $all_genres = getGenres();
            while ($g = $all_genres->fetch_object()):
            ?>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="genres[]"
                        value="<?= $g->genre_id ?>" id="genre_<?= $g->genre_id ?>">
                    <label class="form-check-label" for="genre_<?= $g->genre_id ?>">
                        <?= $g->genre_title ?>
                    </label>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Language</label>
        <div class="input-group">
            <select name="languageInput" id="langSelect" class="form-select placeholder-gray <?= $langErr ? 'is-invalid' : '' ?>" onchange="handleLanguageChange(this)">
                <option value="" disabled selected hidden>Select Language</option>
                <?php while ($langObj = $languages->fetch_object()) { ?>
                    <option value="<?= $langObj->language_id ?>"><?= $langObj->language_title ?></option>
                <?php } ?>
                <option value="ADD_NEW" class="text-primary fw-bold">+ Add New Language</option>
            </select>
            <input type="text" name="new_language" id="newLangInput" class="form-control" placeholder="Type new language..." style="display:none;">
            <button class="btn btn-outline-danger" type="button" id="backBtn" onclick="resetToSelect()" style="display:none;">Cancel</button>
        </div>
        <div class="text-danger small"><?= $langErr ?></div>
    </div>

    <div class="d-flex justify-content-end mb-5">
        <button type="submit" class="btn btn-primary px-4">Submit</button>
    </div>
</form>

<script>
    // 1. New function to update the poster placeholder with the uploaded image before submitting.
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Update the src of the <img> tag
                document.getElementById('posterPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ... [Your existing handleLanguageChange and resetToSelect functions go here] ...
    function handleLanguageChange(selectElement) {
        selectElement.classList.remove('placeholder-gray');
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
        document.getElementById('langSelect').value = "";
        document.getElementById('newLangInput').value = "";
    }
</script>