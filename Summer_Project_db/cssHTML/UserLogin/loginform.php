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
        <input type="text" id="Username" name="username" placeholder="Username" oninput="validateUname()" value=<?php echo $username; ?> >
        <div id="uname-error" style="color: red;"></div>
        <input type="password" id="password" name="password" placeholder="Password" oninput="validatePw()">
        
        <div id="pw-error" style="color: red;"></div>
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
  <script src="javascript.js"></script>
</body>

</html>
<?php
// if (isset($_POST['submit'])) {
  //   $username = filter_var($_POST['username']);
  //   $password = $_POST['password'];

  //   $query1 = "SELECT * FROM `signup_tbl` WHERE username= '$username'";
  //   $result1 = mysqli_query($con, $query1);
  //   if (empty($username) || empty($password)) {
  //     echo '<p style="color: red;">Email and password are required fields</p>';
  //   } else if ($result1) {
  //     $row = mysqli_fetch_assoc($result1);
  //     $hashedPassword = $row['password'];
  //     $id = $row['ID'];
  //     if (password_verify($password, $hashedPassword)) {
  //       if ($row['is_admin'] == 1) {
  //         header('Location: adm.php');
  //         exit();
  //       }
        
  //       session_start();
  //       $_SESSION['name'] = $username;
        
  //       if (isset($_POST['chk_rem'])) {
  //         setcookie("username", $username, time() + 60);
  //       }
  //       header('location:ProfileOFGulf.php');
  //       exit();
  //     }else {
  //       echo "<p style='color: red'>Invalid email or Incorrect password!!!</p>";
  //     }
  //   }
  // }

  ?>