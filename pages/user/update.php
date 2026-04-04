<?php
$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: ./?page=user/list");
    exit();
}

$targetUser = readUser($id);

if ($targetUser == null || $targetUser->level == "ADMIN") {
    header("Location: ./?page=user/list");
    exit();
}

$username = $targetUser->username;
$name = $targetUser->name;
$usernameErr = $nameErr = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['usernameInput'] ?? '');
    $name = trim($_POST['nameInput'] ?? '');
    $pwd = $_POST['pwdInput'] ?? ''; // This can be empty
    $photo = $_FILES['photo'];

    if (empty($username) || empty($name)) {
        $usernameErr = empty($username) ? "Username required" : "";
        $nameErr = empty($name) ? "Name required" : "";
    } else {
        try {
            if (updateUser($id, $name, $username, $pwd, $photo)) {
                echo '<div class="alert alert-success">
                Updated successfully!
                <a href="./?page=user/list">User List</a>
                </div>';

                $targetUser = readUser($id);
                $username = $targetUser->username;
                $name = $targetUser->name;
            } else {
                echo '<div class="alert alert-danger">Something went wrong.</div>';
            }
        } catch (\Throwable $th) {
            echo '<div class="alert alert-danger">' . $th->getMessage() . '</div>';
        }
    }
}
?>

<div class="container mt-4">
    <?php echo $message; ?>

    <form class="col-md-10 col-lg-6 mx-auto shadow-sm p-4 rounded bg-dark text-white"
        method="post"
        action="?page=user/update&id=<?php echo $id; ?>"
        enctype="multipart/form-data">

        <h3 class="mb-4 text-center">Update Profile</h3>

        <div class="text-center mb-4">
            <input name="photo" type="file" id="profileUpload" hidden>

            <label role="button" for="profileUpload" title="Click to change photo">
                <img src="<?php echo $targetUser->photo ?? './assets/images/emptyuser.png' ?>"
                    id="previewImage"
                    class="rounded-circle img-thumbnail"
                    style="width: 150px; height: 150px; object-fit: cover;">
                <div class="text-muted small mt-2">Click photo to select new</div>
            </label>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="usernameInput"
                class="form-control <?php echo $usernameErr ? 'is-invalid' : ''; ?>"
                value="<?php echo htmlspecialchars($username); ?>">
            <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="nameInput"
                class="form-control <?php echo $nameErr ? 'is-invalid' : ''; ?>"
                value="<?php echo htmlspecialchars($name); ?>">
            <div class="invalid-feedback"><?php echo $nameErr; ?></div>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="pwdInput" class="form-control" placeholder="••••••••">
        </div>

        <div class="d-flex justify-content-end mb-5">
            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
        </div>
    </form>
</div>