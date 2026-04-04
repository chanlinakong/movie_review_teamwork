<?php
$username = $name = $pwd = $conPwd = '';
$usernameErr = $nameErr = $pwdErr = $conPwdErr = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $username = trim($_POST['usernameInput'] ?? ''); //trim($_POST['usernameInput'],$)=>trim $ on each side
  $name = trim($_POST['nameInput'] ?? '');
  $pwd = $_POST['pwdInput'] ?? '';
  $conPwd = $_POST['conPwdInput'] ?? '';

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
      // echo '<div class="alert alert-success" role="alert">Registered Successfully! <a href="./?page=login">Login</a></div>';
      echo '
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Registered Successfully",
                text: "Do you want to log in now?",
                icon: "success",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, log me in",
                cancelButtonText: "Later"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "./?page=login";
                }
            });
        });
        </script>
        ';
    } else {
      echo '
        <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                title: "Registration Failed",
                text: "Something went wrong. Please try again.",
                icon: "error",
                confirmButtonColor: "#d33",
                confirmButtonText: "OK"
            });
        });
        </script>
      ';
    }
  }
}
?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="card register-card shadow-lg border-0 rounded-4 p-4" style="max-width: 450px; width: 100%;">

    <!-- Header -->
    <div class="text-center mb-4">
      <h3 class="fw-bold">Create Account</h3>
      <p class="text-muted small">Sign up to get started</p>
    </div>

    <form method="post" action="?page=register">

      <!-- Username -->
      <div class="mb-3">
        <label for="usernameInput" class="form-label">Username</label>
        <input type="text" class="form-control <?php echo empty($usernameErr) ? '' : 'is-invalid'; ?>"
          id="usernameInput" name="usernameInput" placeholder="Enter username"
          value="<?php echo empty($usernameErr) ? '' : htmlspecialchars($username); ?>">
        <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
      </div>

      <!-- Name -->
      <div class="mb-3">
        <label for="nameInput" class="form-label">Name</label>
        <input type="text" class="form-control <?php echo empty($nameErr) ? '' : 'is-invalid'; ?>" id="nameInput"
          name="nameInput" placeholder="Enter your name"
          value="<?php echo empty($nameErr) ? '' : htmlspecialchars($name); ?>">
        <div class="invalid-feedback"><?php echo $nameErr; ?></div>
      </div>

      <!-- Password -->
      <div class="mb-3">
        <label for="pwdInput" class="form-label">Password</label>
        <input type="password" class="form-control <?php echo empty($pwdErr) ? '' : 'is-invalid'; ?>" id="pwdInput"
          name="pwdInput" placeholder="Create password">
        <div class="invalid-feedback"><?php echo $pwdErr; ?></div>
      </div>

      <!-- Confirm Password -->
      <div class="mb-2">
        <label for="conPwdInput" class="form-label">Confirm Password</label>
        <input type="password" class="form-control <?php echo empty($conPwdErr) ? '' : 'is-invalid'; ?>"
          id="conPwdInput" name="conPwdInput" placeholder="Confirm password">
        <div class="invalid-feedback"><?php echo $conPwdErr; ?></div>
      </div>

      <!-- Terms -->
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="terms">
        <label class="form-check-label small" for="terms">
          I agree to the terms & conditions
        </label>
      </div>

      <!-- Submit -->
      <div class="d-grid blue-btn">
        <button type="submit" class="btn btn-primary rounded-3">
          Register
        </button>
      </div>

    </form>

    <!-- Footer -->
    <div class="text-center mt-4 small-text">
      <small>
        Already have an account?
        <a href="?page=login" class="login-link text-decoration-none">Login</a>
      </small>
    </div>

  </div>
</div>