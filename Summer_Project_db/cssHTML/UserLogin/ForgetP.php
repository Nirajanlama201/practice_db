<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="ForgetP.css">
</head>
<body>
  <div class="container">
    <div class="forgot-box">
      <h2>Forgot Password</h2>
      <form id="forgot-form" action="#" method="post" onsubmit="return validateForm()">
        <input type="email" id="email" name="email" placeholder="Email" required>
        <input type="submit" value="Reset Password">
      </form>
      <div class="options">
        <p>Remembered your password? <a href="loginform.php">Login</a></p>
      </div>
    </div>
  </div>
  <script>
    function validateForm() {
      var email = document.getElementById("email").value;
      if (email.trim() === "") {
        alert("Please enter your email.");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
