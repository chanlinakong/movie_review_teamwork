<?php

$id = $_GET["id"];
$targetUser = readUser($id);
if ($targetUser == null || $targetUser->level == "ADMIN") {
    header("Location: ./?page=user/list");
}

$username = $targetUser->username;
$name = $targetUser->name;
$usernameErr = $nameErr = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['usernameInput'] ?? '');
    $name = trim($_POST['nameInput'] ?? '');
    $pwd = $_POST['pwdInput'] ?? '';
    $photo = $_FILES['photo'];

    if (empty($username)) {
        $usernameErr = "Please input username!";
    }

    if (empty($name)) {
        $nameErr = "Please input your name!";
    }

    if ($targetUser->username !== $username & usernameExist($username)) {
        $usernameErr = "Username already existed";
    }

    if (empty($usernameErr) && empty($nameErr)) {
        try {
            if (updateUser($id, $name, $username, $pwd, $photo)) {
                $name = $username = $pwd = '';
                echo '
                        <div class="alert alert-success" role="alert">
                        Updated Success. 
                        <a href="./?page=user/list">User List</a>
                        </div>';
            } else {
                echo '
                        <div class="alert alert-danger" role="alert">
                        Try Again. 
                        </div>';
            }
        } catch (\Throwable $th) {
            echo '<div class="alert alert-danger" role="alert">
        ' . $th->getMessage() . '</div>';
        }
    }
}
?>
<form class="col-md-10 col-lg-6 mx-auto" method="post" action="?page=user/update&id=<?php echo $id; ?>"
    enctype="multipart/form-data">
    <div class="container mt-4">
    <h3 class="mt-2">Update User</h3>
    </div>
    <div class="d-flex justify-content-center">
        <input name="photo" type="file" id="profileUpload" hidden>
        <label role="button" for="profileUpload">
            <img src="<?php echo $targetUser->photo ?? './assets/images/emptyuser.png' ?>" class="rounded img-thumbnail"
                style="max-width: 200px;">
        </label>
    </div>
    <div class="mb-3">
        <label for="usernameInput" class="form-label">Username</label>
        <input type="text" class="form-control <?php echo empty($usernameErr) ? '' : 'is-invalid'; ?>"
            id="usernameInput" name="usernameInput"
            value="<?php echo $username ?>">
        <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
    </div>

    <div class="mb-3">
        <label for="nameInput" class="form-label">Name</label>
        <input type="text" class="form-control <?php echo empty($nameErr) ? '' : 'is-invalid'; ?>" id="nameInput"
            name="nameInput" value="<?php echo $name; ?>">
        <div class="invalid-feedback"><?php echo $nameErr; ?></div>
    </div>

    <div class="mb-3">
        <label for="pwdInput" class="form-label">Password</label>
        <input type="password" class="form-control" id="pwdInput" name="pwdInput">
        <div class="invalid-feedback"></div>
    </div>
<div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary">Submit</button>
</div>
</form>