<?php
$username = $name = $pwd = $conPwd = '';
$usernameErr = $nameErr = $pwdErr = $conPwdErr = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $username = trim($_POST['usernameInput'] ?? ''); //trim($_POST['usernameInput'],$)=>trim $ on each side
  $name     = trim($_POST['nameInput'] ?? '');
  $pwd      = $_POST['pwdInput'] ?? '';
  $conPwd   = $_POST['conPwdInput'] ?? '';

  if (empty($username)) {
    $usernameErr = "Please input username!";
  }

  if (empty($name)) {
    $nameErr = "Please input your name!";
  }

  if (empty($pwd)) {
    $pwdErr = "Please input password!";
  }

  if (empty($conPwd)) {
    $conPwdErr = "Please confirm password!";
  }

  if (!empty($pwd) && !empty($conPwd) && $pwd !== $conPwd) {
    $conPwdErr = "Password do not match!";
  }

  if (usernameExist($username)) {
    $usernameErr = "Username already existed";
  }

  if (empty($usernameErr) && empty($nameErr) && empty($pwdErr)) {
    if (registerUser($name, $username, $pwd)) {
      echo '<div class="alert alert-success" role="alert">Registered Successfully! <a href="./?page=login">Login</a></div>';
    } else {
      echo '<div class="alert alert-danger" role="alert"> Try Again! </div>';
    }
  }
}
?>

<form class="col-md-10 col-lg-6 mx-auto" method="post" action="?page=register">
      <div class="container mt-4"></div>
  <h3 class="mt-2">Register</h3>
  <div class="mb-3">
    <label for="usernameInput" class="form-label">Username</label>
    <input type="text"
      class="form-control <?php echo empty($usernameErr) ? '' : 'is-invalid'; ?>"
      id="usernameInput"
      name="usernameInput"
      value="<?php echo empty($usernameErr) ? '' : htmlspecialchars($username); ?>">
    <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
  </div>

  <div class="mb-3">
    <label for="nameInput" class="form-label">Name</label>
    <input type="text"
      class="form-control <?php echo empty($nameErr) ? '' : 'is-invalid'; ?>"
      id="nameInput"
      name="nameInput"
      value="<?php echo empty($nameErr) ? '' : htmlspecialchars($name); ?>">
    <div class="invalid-feedback"><?php echo $nameErr; ?></div>
  </div>

  <div class="mb-3">
    <label for="pwdInput" class="form-label">Password</label>
    <input type="password"
      class="form-control <?php echo empty($pwdErr) ? '' : 'is-invalid'; ?>"
      id="pwdInput"
      name="pwdInput">
    <div class="invalid-feedback"><?php echo $pwdErr; ?></div>
  </div>

  <div class="mb-3">
    <label for="conPwdInput" class="form-label">Confirm Password</label>
    <input type="password"
      class="form-control <?php echo empty($conPwdErr) ? '' : 'is-invalid'; ?>"
      id="conPwdInput"
      name="conPwdInput">
    <div class="invalid-feedback"><?php echo $conPwdErr; ?></div>
  </div>
  <div class="d-flex justify-content-end">
      <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>