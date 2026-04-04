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

<form method="post" action="./?page=login" class="col-md-10 col-lg-6 mx-auto">
  <div class="container mt-4">
  <h3>Login</h3>
  </div>
  <div class="mb-3">
    <label for="username" class="form-label">Username</label>
    <input type="text" class="form-control <?php  echo empty($usernameErr) ? '' : 'is-invalid'; ?>" id="username" aria-describedby="fill in username" name="username" value="<?php echo $username; ?>">
    <div class="invalid-feedback"><?php echo $usernameErr; ?></div>
  </div>
  <div class="mb-3">
    <label for="passwd" class="form-label">Password</label>
    <input type="password" class="form-control <?php  echo empty($passwdErr) ? '' : 'is-invalid'; ?>" id="passwd" name="passwd">
    <div class="invalid-feedback"><?php echo  $passwdErr; ?></div>
  </div>
  <div class="d-flex justify-content-end">
      <button type="submit" class="btn btn-primary">Submit</button>
  </div>
</form>
<?php

?>