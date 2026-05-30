<?php
$username='';
if(isset($_COOKIE['username'])){
  $username=$_COOKIE['username'];
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="loginform.css">
</head>
<body>
  <div class="container">
    <div class="login-box">
      <h2>Login</h2>
      <form id="login-form" action="login.php" method="post" onsubmit="return validateForm()">
        <input type="text" id="username" name="username" placeholder="Username" value=<?php echo $username; ?>>
        <input type="password" id="password" name="password" placeholder="Password" >
        <br>
        <input type="checkbox" name="chk_rem">Remember
        <input type="submit" value="Login">
      </form>
      <div class="options">
        <a href="ForgetP.php" onclick="message()">Forgot Password?</a>
        <a href="signup.php">Sign Up</a>
      </div>
    </div>
  </div>
  <a href="home.php" class="retrieve">click</a>
  <script>
    function message() {
      alert("Remember your password");
    }

    function validateForm() {
      var username = document.getElementById("username").value;
      var password = document.getElementById("password").value;

      // Simple validation
      if (username.trim() === "" || password.trim() === "") {
        alert("Username and password are required.");
        return false;
      }

      return true;
    }
  </script>
</body>

</html>