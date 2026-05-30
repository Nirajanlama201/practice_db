<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Orientation.css">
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
                    <button class="dropbtn">Services</button>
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
            <h2>Orientation</h2>
            <div class="link">
                <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
                <a href="##">Orientation</a>
            </div>
        </div>
    </header>
    <div class="main-orientation-box">
        <div class="first-orientation">
            <p>particularly in the context of preparing individuals before they go abroad,
                the purpose of orientation is to empower individuals with the knowledge, skills, and support they need
                to thrive in a new and unfamiliar environment, whether for work, study, or personal reasons. </p>
        </div>
        <div class="second-orientation">
            <span>Training duration</span>
            <p>Training will be of two days. Among two days, first day will be of 6 hours and 30 minutes and second day
                will be of 6 hours. Altogether it will be of 12 hours and 30 minutes.</p>
            <p>Total participants: 25 participants can be kept in each training.</p><hr>
        </div>
        <div class="third-orientation">
            <ul>
                <li class="title">Important Documents</li>
                <li>Passport</li>
                <li>Labor acceptance</li>
                <li>Document of insurance</li>
                <li>Medical Test Report<hr></li>
            </ul>
        </div>
        <div class="fourth-orientation">
            <ul>
                <li class="function">several important functions:</li>
                <li>Orientation familiarizes individuals with the new environment, whether it's a new country,
                    workplace, or educational institution.<hr></li>
                <li>Orientation provides essential information and resources to prepare individuals for the challenges
                    they may encounter in the new environment. <hr></li>
                <li>Utilization of money and shell.<hr></li>
                <li>Orientation promotes cultural sensitivity and awareness by educating individuals about the cultural
                    differences they may encounter. <hr></li>
                <li>Orientation equips individuals with the knowledge and skills to navigate potential risks and
                    challenges effectively.<hr></li>
                <li>Evaluation and completion of learning.<hr></li>
                <li>Health check-up and consultation about safe-sex behaviors, blames, discrimination and venerable
                    diseases.<hr></li>
                <li>Introduction to HIV & AIDS, its transmission and non-transmission, its stages and its prevention.
                <hr></li>
            </ul>
        </div>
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