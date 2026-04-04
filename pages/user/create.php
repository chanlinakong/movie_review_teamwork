<?php
$username = $name = $pwd = '';
$usernameErr = $nameErr = $pwdErr = '';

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

  if (empty($pwd)) {
    $pwdErr = "Please input password!";
  }

  if (usernameExist($username)) {
    $usernameErr = "Username already existed";
  }

  if (empty($usernameErr) && empty($nameErr) && empty($pwdErr)) {
    try {
      if (createUser($name, $username, $pwd, $photo)) {
        $name = $username = $pwd = '';
        echo '
        <div class="alert alert-success" role="alert">
          Create Success. 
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
<form class="col-md-10 col-lg-6 mx-auto" method="post" action="?page=user/create" enctype="multipart/form-data">
  <h3 class="mt-2">Create User</h3>
  <div class="d-flex justify-content-center">
    <input name="photo" type="file" id="profileUpload" hidden>
    <label role="button" for="profileUpload">
      <img src="./assets/images/emptyuser.png" class="rounded img-thumbnail" style="max-width: 200px;">
    </label>
  </div>
  <div class="mb-3">
    <label for="usernameInput" class="form-label">Username</label>
    <input type="text" class="form-control <?php echo empty($usernameErr) ? '' : 'is-invalid'; ?>" id="usernameInput"
      name="usernameInput" value="<?php echo empty($usernameErr) ? '' : htmlspecialchars($username); ?>">
    <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
  </div>

  <div class="mb-3">
    <label for="nameInput" class="form-label">Name</label>
    <input type="text" class="form-control <?php echo empty($nameErr) ? '' : 'is-invalid'; ?>" id="nameInput"
      name="nameInput" value="<?php echo empty($nameErr) ? '' : htmlspecialchars($name); ?>">
    <div class="invalid-feedback"><?php echo $nameErr; ?></div>
  </div>

  <div class="mb-3">
    <label for="pwdInput" class="form-label">Password</label>
    <input type="password" class="form-control <?php echo empty($pwdErr) ? '' : 'is-invalid'; ?>" id="pwdInput"
      name="pwdInput">
    <div class="invalid-feedback"><?php echo $pwdErr; ?></div>
  </div>
  <div class="d-flex justify-content-end">
    <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>