<?php
if (isset($_POST['submit'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["file"]["name"]);
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_type = array("jpg","jpeg","png","gif","pdf");
    if(move_uploaded_file($_FILES["file"]["tmp_name"],$target_file)){
        $filename = $_FILES["file"]["name"];
    }
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address1 = $_POST['address1'];
    $address2 = $_POST['address2'];
    $message = $_POST['message'];
    // for CV
    $pdfName = $_FILES['pdfFile']['name'];
    $pdfTmpName = $_FILES['pdfFile']['tmp_name'];
    // for images
    $fileUpload = $_FILES['fileUpload']['name'];
    $location = "images/$fileUpload";
    // for scanned passport
    // $passport = $_FILES['passport']['name'];
    $query = "INSERT INTO `apply_job_db`( `FullName`, `Email`, `ContactNumber`, `PermanentAddress`, `CurrentAddress`, `Message`, `CV`, `LatestPhoto`, `ScannedPassport`) VALUES ('$name','$email',$phone,'$address1','$address2','$message','$pdfName','$location','$filename')";
    $connect = mysqli_connect('localhost', 'root', '');
    // Further CV
    $pdfContent = file_get_contents($pdfTmpName);
    $pdfBinary = mysqli_real_escape_string($connect, $pdfContent);
    move_uploaded_file($_FILES['fileUpload']['tmp_name'], "$location");
    // move_uploaded_file($_FILES['passport']['name'], $passport);
    $db = mysqli_select_db($connect, "summer_project_db");
    $result = mysqli_query($connect, $query);

    echo"
    <script>
    alert('Sent Successfully');
    document.location.href = 'employmentCat.php';
    </script>
    ";
}
?>