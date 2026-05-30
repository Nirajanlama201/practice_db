<?php
// include("SummerProject_Menu.php")
?>

<?php
include("connection.php");
//     $username = mysqli_real_escape_string($con,$_POST['username']);
//     $Password = mysqli_real_escape_string($con,$_POST['password']);
//     $password = md5($Password);
//     $querry = "SELECT * FROM `signup_tbl` WHERE `username`='$username' && `password`='$password'  and `status`='Activate'";
//     // die($querry);
//     include("connection.php");
//     $result=mysqli_query($con,$querry);
//     $rows = mysqli_affected_rows($con);
//     if ($rows == 0) {
//         echo "Either username or password is wrong or you are not activated";
//     } else {
//         session_start();
//         $_SESSION['name'] = $username;
//         header('location:ProfileOFGulf.php');
//     }
?>


<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'summer_project_db';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT * FROM `signup_tbl` WHERE username=? AND status=? ");
    $stmt->bindParam(1, $username);
    $stmt->bindParam(2, $status);
    $username= $_POST['username'];
    $status='Activate';
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        session_start();
        $_SESSION['name'] = $username;
        header('location:ProfileOFGulf.php');
    } else {
        echo "Authentication failed";
    }

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$conn = null;
?>

