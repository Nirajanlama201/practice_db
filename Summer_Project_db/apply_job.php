<?php
if(isset($_POST['submit'])){
    // print_r($_FILES);
    // die();
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $message = $_POST['message'];
    $resume1 = $_POST['resume1'];
    $fileUpload = $_FILES['fileUpload']['name'];
    $resume3 = $_POST['resume3'];
    $query = "INSERT INTO `apply_job_db`(`Full Name`, `Email`, `Contact Number`, `Permanent Address`, `Current Address`, `Message`, `CV`, `Latest Photo`, `Scanned Passport`) VALUES ('$name','$email',$phone,'$address1','$address2','$message','$resume1','$fileUpload','$resume3')";
    move_uploaded_file($_FILES['fileUpload']['tmp_name'],"images/$fileUpload");
    $connect = mysqli_connect('localhost', 'root', '');
    $db = mysqli_select_db($connect, "summer_project_db");
    $result = mysqli_query($connect, $query);
    echo "data updated";
}
    ?>


