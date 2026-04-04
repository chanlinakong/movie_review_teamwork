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

if(isset($_POST['uploadPhoto']) && isset($_FILES['photo'])){
    $photo = $_FILES['photo'];
    if(empty($photo['name'])){
        echo '<div class="alert alert-danger" role="alert">
                Please select a photo to upload. 
            </div>';
    }else{
        try{
            if(changeProfileImage($photo)){
                echo '<div class="alert alert-success" role="alert">
                    Profile image changed successfully.
                </div>';   
            }else{
                echo '<div class="alert alert-danger" role="alert">
                    Failed to change profile image.
                </div>';  
            }
        }catch (Exception $e){
            echo '<div class="alert alert-danger" role="alert">
                ' . $e->getMessage() . '
            </div>';
        }
    }
}

if(isset($_POST['deletePhoto'])){
    if(!deleteProfileImage()){
        echo '<div class="alert alert-danger" role="alert">
            Could not Delete the Profile Picture!
        </div>';
    }
        
    
}

?>
    <div class="container mt-4"></div>
<div class="row">
    <div class="col-6">
        <div class="d-flex justify-content-center">
            <form method="post" action="./?page=profile" enctype="multipart/form-data">
                <div class="d-flex justify-content-center">
                    <input name="photo" type="file" id="profileUpload" hidden>
                    <label role="button" for="profileUpload">
                        <img src="<?php echo loggedInUser()->photo ?? './assets/images/emptyuser.png' ?>" class="rounded img-thumbnail" style="max-width: 200px;">
                    </label>
                </div>
                <div class="d-flex justify-content-center">
                    <button name="deletePhoto" type="submit" class="btn btn-danger">Delete</button>
                    <button name="uploadPhoto" type="submit" class="btn btn-success">Upload</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-6">
        <form class="col-md-10 col-lg-6 mx-auto" method="post" action="?page=profile">
            <div class="mb-3">
                <label for="oldPasswordInput" class="form-label">Old Password</label>
                <input type="password" class="form-control <?php echo empty($oldPasswordErr) ? '' : 'is-invalid'; ?>"
                    value="<?php echo $validPasswd ? $oldPassword : '' ?>"
                    id="oldPasswordInput" name="oldPasswordInput">
                <div class="invalid-feedback"><?php echo $oldPasswordErr; ?></div>
            </div>

            <div class="mb-3">
                <label for="newPasswordInput" class="form-label">New Password</label>
                <input type="password" class="form-control <?php echo empty($newPasswordErr) ? '' : 'is-invalid'; ?>"
                    id="newPasswordInput" name="newPasswordInput">
                <div class="invalid-feedback"><?php echo $newPasswordErr; ?></div>
            </div>

            <div class="mb-3">
                <label for="confirmPasswordInput" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirmPasswordInput" name="confirmPasswordInput">
            </div>
            <div class="d-flex justify-content-end">
                <button type="submit" name="changePasswd" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>