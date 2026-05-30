<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demand Details</title>
    <link rel="stylesheet" href="demandDetails.css">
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
                <li><a href="home.php">Home</a></li>
                <li><a href="AboutUS.php">About</a></li>
                <li><a href="recruitment.php">Recruitmeant</a></li>
                <li><a href="contactUs.php">contact</a></li>
                <div class="dropdown">
                    <button class="dropbtn">Services <i class="fa fa-caret-down"></i></button>
                    <div class="dropdown-content">
                        <a href="employmentCat.php">Employment</a>
                        <a href="demandChart.php">Demand</a>
                        <a href="#">Service 3</a>
                    </div>
                </div>

            </ul>
        </div>
    </nav>
    <header>
        <div class="header-content">
            <h2>Cook</h2>
            <div class="link">
                <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
                <a href="##">Demand details</a>
            </div>
        </div>
    </header>
    <div class="table-container">
        <table border="1">
            <caption>company name: <span>Jordan</span></caption>
            <tr>
                <th align="center">Country:&nbsp;&nbsp;Romania</th>
                <th>City:Bucharest</th>
            </tr>
            <tr>
                <td>Salary:&nbsp;&nbsp;Nrs 0</td>
                <td>Quota:&nbsp;&nbsp;10</td>
            </tr>
            <tr>
                <td>Age:&nbsp;&nbsp;25-45 yrs</td>
                <td>Food:&nbsp;&nbsp;Yes</td>
            </tr>
            <tr>
                <td>Working Hrs:&nbsp;&nbsp;8 hrs/day</td>
                <td>Accomodation:&nbsp;&nbsp;Yes</td>
            </tr>
            <tr>
                <td>Working Days:&nbsp;&nbsp;6 days/week</td>
                <td>Transportation:&nbsp;&nbsp;Yes</td>
            </tr>
            <tr>
                <td>Gender:&nbsp;&nbsp;Male</td>
                <td>Overtime:&nbsp;&nbsp;1</td>
            </tr>
        </table>
        <div class="contact-persion">
            <h3>Contact Person: Surya Bahadur Karki 9851007281</h3>
        </div>
    </div>
    <!-- <div class="apply-link">
        <a href="Formapply.html"><button class="view-profile-btn">Apply Job</button></a>
    </div> -->
    <div class="jobdescription">
        <div class="reqDocs">
            <div class="illus">
                <h1>Line Cooks</h1>
                <p><span>Company Name:</span>AI Tamimi Qatar</p>
                <p><span>Required No:</span>34</p>
                <p><span>Minimum Qualification:</span> SLC</p>
            </div>
            <img src="demandPic/cook.jpeg" alt="">
        </div>
        <div class="apply-link">
            <a href="Formapply.php"><button class="view-profile-btn">Apply Job</button></a>
        </div>
        <hr>
        <h1>Job Description</h1>
        <ul>
            <li><strong>Age Limit: 20-37 years</strong></li>
            <li>Must be well groom, clean, smart and pleasing personality</li>
            <li>Must have good communicable English</li>
            <li>Must have 2-5years of experience in related field</li>
            <li>GCC experience candidate will be highly preferable</li>
            <li>Candidate should be physically well build, mentally fit and strong</li>
            <li>Tattoo in visible body parts will not be acceptable</li>
        </ul>
    </div>
    <footer>
        <div class="footer-box" id="company-description">
            <img src="images/cropped-logo.jpg" alt="Company Logo">
            <h3>Company Description</h3>
            <p>Gulf management pvt. Ltd is registered under the Ministry of
                Labour Government of Nepal License No: 788/065/66. As we specialized in this field,
                we have been also to gain trust and goodwill from our valued clients who
                trust us with repeated business opportunities. We have been providing various
                categories of manpower to our valued clients abroad.</p>
        </div>
        <div class="footer-box" id="input-email">
            <h3>Input Email</h3>
            <form action="email.php" method="post">
                <input type="email" name="email" placeholder="Enter your email">
                <input type="submit" value="Subscribe" name="btn">
            </form>
        </div>
        <div class="footer-box" id="social-media">
            <div class="details">
                <h2>Contact info</h2>
                <hr>
                <ul>
                    <li> +977-9851007281 +977-9801131432</li>
                    <li>GulfMngmt12@gmail.com</li>
                    <li>Gongabu, Kathmandu Nepal</li>
                </ul>
            </div>
            <div class="social-contact">
                <h3>Social Media</h3>
                <hr>
                <ul>
                    <li><a href="#"><img src="footerImage/facebook.jpeg" alt="Facebook"></a></li>
                    <li><a href="#"><img src="footerImage/twitter.jpeg" alt="Twitter"></a></li>
                    <li><a href="#"><img src="footerImage/instagram.jpeg" alt="Instagram"></a></li>
                </ul>
            </div>
        </div>
        <div class="iPro">
            <p>&copy; 2024 My Website. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>