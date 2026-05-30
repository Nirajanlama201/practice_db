<?php
error_reporting(0);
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

<body>
    <nav class="navigation">
        <div class="logo">
            <img src="image/cropped-logo.jpg" alt="">
        </div>
        <div class="mainNav">
            <input type="checkbox" id="check">
            <label for="check" class="checkbtn"><i class="fa-solid fa-bars"></i></label>
            <ul>
                <li><a href="home.html"><i class="fa-solid fa-house"></i>Home</a></li>
                <li><a href="AboutUS.html"><i class="fa-regular fa-address-card"></i>About</a></li>
                <li><a href="recruitment.html"><i class="fa-brands fa-servicestack"></i>Recruitment</a></li>
                <li><a href="contactUs.html"><i class="fa-regular fa-address-book"></i>contact</a></li>
                <!-- <li><a href="##"><i class="fa-regular fa-comment"></i>feedback</a></li> -->
                <div class="dropdown">
                    <button class="dropbtn">Services <i class="fa fa-caret-down"></i></button>
                    <div class="dropdown-content">
                        <a href="employmentCat.html">Employment</a>
                        <a href="demandChart.html">Demand</a>
                        <a href="#">Service 3</a>
                    </div>
                </div>

            </ul>
        </div>
    </nav>
    <header>
        <div class="header-content">
            <h2>Apply Now</h2>
            <div class="link">
                <a href="home.html">home</a><i class="fa-solid fa-arrow-right"></i>
                <a href="##">Apply Now</a>
            </div>
        </div>
    </header>
    <div class="container-form">
        <h2>Job Application Form</h2>

        <div class="job-vacancy">
            <div class="job-title">
                <span id="" style="color: red;">Job title: </span>
                <span id="" style="color: red; font-weight: 400;">adfadf</span>
            </div>
            <div class="job-title">
                <span id="">Company Name: </span>
                <span id="">adfadf</span>
            </div>
            <div class="job-title">
                <span id="">Country:</span>
                <span id="">adfadf</span>
            </div>
        </div>
        <form action="apply_job.php" method="post" enctype="multipart/form-data">
            <div class="details">
                <input type="text" id="name" name="name" placeholder="Full Name" required>
                <input type="email" id="email" name="email" placeholder="Email Address" required>
                <input type="text" id="phone" name="phone" placeholder="Contact Number" required>
            </div>
            <div class="address">
                <input type="text" id="address1" name="address1" placeholder="Permanent Address" required>
                <input type="text" id="address2" name="address2" placeholder="Current Address">
            </div>
            <div class="textA">
                <textarea id="message" name="message" placeholder="Enter Message" required></textarea>
            </div>
            <div class="file-up">
                <div class="file-as">
                    <p>Upload your CV:</p>
                    <label class="custom-file-upload">
                        <input type="file" id="pdfFile" name="pdfFile" accept=".pdf,.doc,.docx" required>Select your file / Upload
                        <!-- <input type="file" id="CV" name="CV" accept=".pdf,.doc,.docx" required>Select your file / Upload -->
                    </label>
                </div>
                <div class="file-as">
                    <p>Upload your Latest Photo:</p>
                    <label class="custom-file-upload">
                        <input type="file" id="fileUpload" name="fileUpload" accept=".JPG, .png, .jpeg">Select your file / Upload
                    </label>
                    </label>
                </div>
                <div class="file-as">
                    <p>Upload your Scanned Passport:</p>
                    <label class="custom-file-upload">
                        <input type="file" id="passport" name="passport" accept=".pdf,.doc,.docx">Select your file / Upload
                    </label>
                </div>
            </div>

            <div class="submit">
                <input type="submit" name="submit" value="Submit">
            </div>
        </form>
    </div>
    <footer>
        <div class="aboutMe foot">
            <img src="image/cropped-logo.jpg" alt="">
            <h2>ABOUT ME</h2>
            <p>Golf management pvt. Ltd is registered under the Ministry of
                Labour Government of Nepal License No: 788/065/66. As we specialized in this field,
                we have been also to gain trust and goodwill from our valued clients who
                trust us with repeated business opportunities. We have been providing various
                categories of manpower to our valued clients abroad.</p>
            <p>Copyright ©2024 All rights reserved | This template is made with by <span>Colorlib</span></p>
        </div>
        <div class="Newsletter foot">
            <h2> NEWSLETTER</h2>
            <div class="para">
                <p>Stay updated with our latest trends</p>
                <input type="text" placeholder="Email Address"><a href=""><i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="follow foot">
            <h2>Contact info</h2>
            <hr>
            <ul>
                <li> +977-9851007281 +977-9801131432</li>
                <li>GulfMngmt12@gmail.com</li>
                <li>Gongabu, Kathmandu Nepal</li>
            </ul>
            <h2>social info</h2>
            <hr>
            <div class="social">
                <a href=""><i class="fa-brands fa-facebook"></i></a>
                <a href=""><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>
    </footer>
</body>

</html>