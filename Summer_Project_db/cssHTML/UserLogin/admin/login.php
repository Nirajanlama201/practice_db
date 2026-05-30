<?php
// include("SummerProject_Menu.php")
?>

<?php
include("connection.php");
?>


<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'summer_project_db';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $conn->prepare("SELECT * FROM `signup_tbl` WHERE username=? AND password=? AND status=? ");
    $stmt->bindParam(1, $username);
    $stmt->bindParam(2, $password);
    $stmt->bindParam(3, $status);
    $username= $_POST['username'];
    $password= $_POST['password'];
    $password=md5($password);
    $status='Activate';
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {

            if ($row['is_admin'] == 1) {
                header('Location: adm.php');
                exit();
            }
        if(isset($_POST['chk_rem'])){
            setcookie("username",$username,time()+60);
        }
        session_start();
        $_SESSION['name'] = $username;
        header('location:ProfileOFGulf.php');
    } else {
        echo "Authentication failed";
        header('location:loginform.php');
    }

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

$conn = null;
?>

