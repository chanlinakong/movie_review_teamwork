<?php
  
  $usernameErr = $passwdErr = '';
  $username = $passwd = '';

  if (isset($_POST['username']) && isset($_POST['passwd'])) {
    $username = $_POST['username'];
    $passwd = $_POST['passwd'];

    if(empty($username)){
      $usernameErr = 'Please input username!';
    }
    if(empty($passwd)){
      $passwdErr = 'Please input password';
    }
    
    if(empty($usernameErr) && empty($passwdErr)){
      $user = logUserIn($username,$passwd);
      if($user !== false){// if user is object
        $_SESSION['user_id'] = $user->user_id;//or use id (most usage)
        if(isAdmin()){
          header("Location: ./?page=admin_site/dashboard");
        }else{
          header("Location: ./?page=user_site/home");
          include './includes/carousel.php';
        }
      }else{
        $usernameErr = "User Not Found or Incorrect Password!";
      }
    }  
  }
?>

<div class="container d-flex align-items-center justify-content-center min-vh-100">
  <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 420px; width: 100%;">
    
    <div class="text-center mb-4">
      <h3 class="fw-bold">Welcome Back</h3>
      <p class="text-muted small">Login to your account</p>
    </div>

    <form method="post" action="./?page=login">

      <!-- Username -->
      <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input 
          type="text" 
          class="form-control <?php echo empty($usernameErr) ? '' : 'is-invalid'; ?>" 
          id="username" 
          name="username" 
          placeholder="Enter your username"
          value="<?php echo $username; ?>"
        >
        <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
      </div>

      <!-- Password -->
      <div class="mb-2">
        <label for="passwd" class="form-label">Password</label>
        <input 
          type="password" 
          class="form-control <?php echo empty($passwdErr) ? '' : 'is-invalid'; ?>" 
          id="passwd" 
          name="passwd"
          placeholder="Enter your password"
        >
        <div class="invalid-feedback"><?php echo $passwdErr; ?></div>
      </div>

      <!-- Options -->
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="remember">
          <label class="form-check-label small" for="remember">
            Remember me
          </label>
        </div>
        <a href="#" class="small text-decoration-none">Forgot password?</a>
      </div>

      <!-- Submit -->
      <div class="d-grid">
        <button type="submit" class="btn btn-primary rounded-3">
          Login
        </button>
      </div>

    </form>

    <!-- Footer -->
    <div class="text-center mt-4">
      <small class="text-muted">
        Don't have an account? <a href="./?page=register" class="text-decoration-none">Sign up</a>
      </small>
    </div>

  </div>
</div>
<?php

?>