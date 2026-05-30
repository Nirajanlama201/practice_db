<!DOCTYPE html>
<html lang="en">
<style>
    @media(max-width: 470px){
        .center{
            width: 88%;
        }
    }
</style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="" method="post">
    <div class="center">
            username: <input type="text" name="username">
            password: <input type="text" name="password">
            <div class="forgetpass" onclick="message()"><a href="" class="link">forget password</a></div>
            <input type="submit" name="btn">
            <div class="signup">new member?<a href="" class="link">signUp</a></div>
        </div>
    </form>
    <script>
        function message() {
            alert("Remember your password");
        }
    </script>
</body>
</html>

<?php
if (isset($_POST['username']) && isset($_POST['password'])) {
    $email = $_POST['username'];
    $password = $_POST['password'];
    $encryptedPass = md5($password);
    $query = "INSERT INTO `signup_tbl`(`username`, `password`, `status`) VALUES ('$email','$encryptedPass','pending')";
    $connect = mysqli_connect('localhost', 'root', '');
    $db = mysqli_select_db($connect, "summer_project_db");
    $result = mysqli_query($connect, $query);
    echo "user Created";
    exit();
}
?>

