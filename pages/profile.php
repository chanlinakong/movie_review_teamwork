<?php
$newPassword = $oldPassword = $confirmPassword = '';
$newPasswordErr = $oldPasswordErr = '';
$validPasswd = false;
if (isset($_POST['oldPasswordInput'], $_POST['newPasswordInput'], $_POST['confirmPasswordInput'], $_POST['changePasswd'])) {
    $newPassword = trim($_POST['newPasswordInput']);
    $oldPassword = trim($_POST['oldPasswordInput']);
    $confirmPassword = trim($_POST['confirmPasswordInput']);

    if (empty($oldPassword)) {
        $oldPasswordErr = 'Please Input Your Old Password!';
    } else {
        $validPasswd = validateOldPasswd($oldPassword);
        if (!$validPasswd) {
            $oldPasswordErr = 'Old Password is incorrect!';
        } else {
            if (empty($newPassword)) {
                $newPasswordErr = 'Please Input Your New Password!';
            }

            if (empty($confirmPassword)) {
                $confirmPasswordErr = 'Please Input Confirm Password!';
            }

            if ($newPassword !== $confirmPassword) {
                $newPasswordErr = 'Password Does Not Match!';
            }
        }
    }

    if (empty($newPasswordErr) && empty($oldPasswordErr) && empty($confirmPasswordErr)) {
        if (updatePasswd($oldPassword, $newPassword)) {
            echo '<div class="alert alert-success" role="alert">Password Changed Successfully!</div>';
            $oldPassword = '';
        } else {
            echo '<div class="alert alert-danger" role="alert">Cannot Change Password!</div>';
        }
    }
}

if (isset($_POST['uploadPhoto']) && isset($_FILES['photo'])) {
    $photo = $_FILES['photo'];
    if (empty($photo['name'])) {
        echo '<div class="alert alert-danger" role="alert">
                Please select a photo to upload. 
            </div>';
    } else {
        try {
            if (changeProfileImage($photo)) {
                echo '<div class="alert alert-success" role="alert">
                    Profile image changed successfully.
                </div>';
            } else {
                echo '<div class="alert alert-danger" role="alert">
                    Failed to change profile image.
                </div>';
            }
        } catch (Exception $e) {
            echo '<div class="alert alert-danger" role="alert">
                ' . $e->getMessage() . '
            </div>';
        }
    }
}

if (isset($_POST['deletePhoto'])) {
    if (!deleteProfileImage()) {
        echo '<div class="alert alert-danger" role="alert">
            Could not Delete the Profile Picture!
        </div>';
    }


}

?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="row g-4 w-100 justify-content-center">

        <!-- Profile Photo -->
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg border-0 rounded-4 p-4 text-center me-5">

                <h5 class="fw-bold mb-3">Profile Picture</h5>

                <form method="post" action="./?page=profile" enctype="multipart/form-data">

                    <input name="photo" type="file" id="profileUpload" hidden>

                    <label for="profileUpload" role="button">
                        <img src="<?php echo loggedInUser()->photo ?? './assets/images/emptyuser.png' ?>"
                            class="rounded-circle img-thumbnail mb-3"
                            style="width: 160px; height: 160px; object-fit: cover;">
                    </label>

                    <p class="text-muted small">Click image to change</p>

                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <button name="deletePhoto" type="submit" class="btn btn-outline-danger rounded-3">
                            Delete
                        </button>
                        <button name="uploadPhoto" type="submit" class="btn btn-primary rounded-3">
                            Upload
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- Change Password -->
        <div class="col-md-6 col-lg-5 ms-5">
            <div class="card shadow-lg border-0 rounded-4 p-4">

                <h5 class="fw-bold mb-4">Change Password</h5>

                <form method="post" action="?page=profile">

                    <div class="mb-3">
                        <label for="oldPasswordInput" class="form-label">Old Password</label>
                        <input type="password"
                            class="form-control <?php echo empty($oldPasswordErr) ? '' : 'is-invalid'; ?>"
                            value="<?php echo $validPasswd ? $oldPassword : '' ?>" id="oldPasswordInput"
                            name="oldPasswordInput" placeholder="Enter old password">
                        <div class="invalid-feedback"><?php echo $oldPasswordErr; ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="newPasswordInput" class="form-label">New Password</label>
                        <input type="password"
                            class="form-control <?php echo empty($newPasswordErr) ? '' : 'is-invalid'; ?>"
                            id="newPasswordInput" name="newPasswordInput" placeholder="Enter new password">
                        <div class="invalid-feedback"><?php echo $newPasswordErr; ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPasswordInput" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPasswordInput"
                            name="confirmPasswordInput" placeholder="Confirm new password">
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" name="changePasswd" class="btn btn-primary rounded-3">
                            Update Password
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>