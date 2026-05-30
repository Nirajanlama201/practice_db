 <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_FILES["file"]) && $_FILES["file"]["error"]==0){
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($_FILES["file"]["name"]);
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_type = array("jpg","jpeg","png","gif","pdf");
            if(!in_array($file_type,$allowed_type)){
                echo"Sorry, only JPG,JPEG,PNG,GIF, and PDF files are allowed.";
            }else{
                if(move_uploaded_file($_FILES["file"]["tmp_name"],$target_file)){
                    $filename = $_FILES["file"]["name"];
                    $filesize = $_FILES["file"]["size"];
                    $filetype = $_FILES["file"]["type"];
                    $q="INSERT INTO `files`(`filename`, `filesize`, `filetype`) VALUES ('$filename',$filesize,'$filetype')";
                    $con=mysqli_connect('localhost','root','');
                    $db=mysqli_select_db($con,"summer_project_db");
                    $result=mysqli_query($con,$q);
                    if($result){
                        echo" The file" . basename($_FILES["file"]["name"]) . "has been uploaded and the information  has been stored in the database";
                    }else{
                        echo"Sorry, there was an error uploading your file and storing information in the datanase:";
                    }
                }
            }
        }
    }

?>

