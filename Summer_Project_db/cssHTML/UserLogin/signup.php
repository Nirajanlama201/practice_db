<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up Page</title>
  <link rel="stylesheet" href="signup.css">
</head>

<body>
  <div class="container">
    <div class="signup-box">
      <h2>Sign Up</h2>
      <form id="signup-form" action="#" method="post" onsubmit="return validateForm()">
        <input type="text" id="Username" name="Username" placeholder="Username" oninput="validateUname()">
        <div id="uname-error" style="color: red;"></div>
        <input type="email" id="email" name="email" placeholder="Email" oninput="validateEmail()">
        <div id="email-error" style="color: red;"></div>
        <input type="password" id="password" name="password" placeholder="Password" oninput="validatePw()">
        <div id="pw-error" style="color: red;"></div>
        <input type="submit" value="Sign Up" name="btn">
      </form>
      <div class="options">
        <p>Already have an account? <a href="loginform.php">Login</a></p>
      </div>
    </div>
  </div>

  <script src="javascript.js"></script>
</body>

</html>

<?php
if (isset($_POST['Username']) && isset($_POST['password'])) {
  $Uname = $_POST['Username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $encryptedPass = md5($password);
  $query = "INSERT INTO `signup_tbl`(`username`, `password`, `email`, `status`) VALUES ('$Uname','$encryptedPass','$email','pending')";
  $connect = mysqli_connect('localhost', 'root', '');
  $db = mysqli_select_db($connect, "summer_project_db");
  $result = mysqli_query($connect, $query);
  echo "user Created wait 10 to 15 monutes";
  // header('location:loginform.php');
  echo"
    <script>
    alert('Signup Successfully Please Wait For a While. Thank You!');
    document.location.href = 'loginform.php';
    </script>
    
    ";
  exit();
}
?>