<?php
session_start();
?>
<?php
$id = $_GET['id'];
$q = "SELECT * FROM `photo_tbl` WHERE id=$id";
$con = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($con, "summer_project_db");
$result = mysqli_query($con, $q);
$data = mysqli_fetch_array($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Now</title>
    <link rel="stylesheet" href="Formapply.css">
    <link rel="stylesheet" href="all.css">
</head>
<style>
    .details {
        display: flex;
    }
</style>

<body>

    <?php
    include("Mainmenu.php")
    ?>
    <header>
        <div class="header-content">
            <h2>Apply Now</h2>
            <div class="link">
                <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
                <a href="##">Apply Now</a>
            </div>
        </div>
    </header>
    <div class="container-form">
        <h2>Job Application Form</h2>

        <div class="job-vacancy">
            <div class="job-title">
                <span id="" style="color: red;"><strong>Job title:</strong> </span>
                <span id="" style="color: red; font-weight: 400;"><?php echo $data['FName']; ?></span>
            </div>
            <div class="job-title">
                <span id=""><strong>Company Name: </strong></span>
                <span id=""><?php echo $data['CompanyName']; ?></span>
            </div>
            <div class="job-title">
                <span id=""><strong>Country:</strong></span>
                <span id=""><?php echo $data['Country']; ?></span>
            </div>
        </div>
        <div class="alert-Container">
            <!-- <form id="jobApplicationForm" enctype="multipart/form-data"> -->
            <form action="./apply_job.php" id="jobApplicationForm" method="post" enctype="multipart/form-data">
                <div class="details">
                    <div>
                        <input type="text" id="Username" name="name" placeholder="Full Name" oninput="validateUname()">
                        <div id="uname-error" style="color: red; width: 300px;"></div>
                    </div>
                    <div>
                        <input type="email" id="email" name="email" placeholder="Email Address" onclick="validateEmail()">
                        <div id="email-error" style="color: red; "></div>
                    </div>
                    <div>
                        <input type="text" id="number" name="phone" placeholder="Contact Number" oninput="validateNum()">
                        <div id="Nw-error" style="color: red;"></div>
                    </div>
                </div>
                <div class="address">
                    <input type="text" id="address1" name="address1" placeholder="Permanent Address" required>
                    <input type="text" id="address2" name="address2" placeholder="Current Address">
                </div>
                <div class="textA">
                    <textarea id="message" name="message" placeholder="Format = (Company Name && Job Title)" required></textarea>
                </div>
                <div class="file-up">
                    <div class="file-as">
                        <p>Upload your CV:</p>
                        <label class="custom-file-upload">
                            <input type="file" id="pdfFile" name="pdfFile" accept=".pdf,.doc,.docx" required>Select your file / Upload
                        </label>
                    </div>
                    <div class="file-as">
                        <p>Upload your Latest Photo:</p>
                        <label class="custom-file-upload">
                            <input type="file" id="fileUpload" name="fileUpload" accept=".JPG, .png, .jpeg">Select your file / Upload
                        </label>
                    </div>
                    <div class="file-as">
                        <p>Upload your Scanned Passport:</p>
                        <label class="custom-file-upload">
                            <input type="file" id="file" name="file">Select your file / Upload
                        </label>
                    </div>
                </div>
                <div class="submit">
                    <input type="submit" name="submit" value="Submit">
                </div>

            </form>
            <!-- <form action="Upload.php" method="post" enctype="multipart/form-data">
                <label for="file">Select PDF:</label>
                <input type="file" name="file" id="file" accept="application/pdf">
                <input type="submit" name="submit" value="Upload">
            </form> -->
        </div>
    </div>
    <script src="javascript.js"></script>
    <?php
    include("Mainmenufoot.php")
    ?>
</body>

</html>