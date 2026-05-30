<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About us</title>
    <link rel="stylesheet" href="all.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <link rel="stylesheet" href="AboutUS.css">
</head>
<body>
    <!-- <nav class="navigation">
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
    </nav> -->

<?php
include("Mainmenu.php")
?>

<header>
    <div class="header-content">
        <h2>About us</h2>
        <div class="link">
            <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
            <a href="##">About us</a>
        </div>
    </div>
</header>
<div class="about-as">
    <div class="descrip-as">
        <h1>WE MAKE RECRUITMENT EASIER</h1>
        <p>
            <strong>Namaste!!</strong>
        </p>
        <p>
            <strong>Greetings from Gulf Management International Pvt.Ltd,</strong>
        </p>
        <p>
            Gulf Management International Pvt.Ltd is an ISO 9001:2015 certified leading Ethical Recruitment Company.
            We are
            established on 2010 with Government License 788/065/66. We are operating with 25 energetic team member
            to serve our distinguish clients. We supplied more than 20 thousand workers to the permitted
            countries.<br>
            We Gulf Management International Pvt.Ltd are fully committed to adhere to all Ethical Recruitment and
            Zero Cost policy in
            all our recruitment process and provide equal opportunities to all the workers without any bias. We
            strictly follow all the labour laws policies in every step of our recruitment.<br>
            We desire to create an unforgettable landmark in the services we provided by retaining inspiration drive
            and an unwavering willingness to always go the extra mile.
        </p>
    </div>
    <div class="nextDesc">
        <img class="img-One" src="logo/tarining.jpeg" alt="">
        <img class="img-two" src="logo/training.jpeg" alt="">
    </div>
</div>
<div class="swiper-container">
    <div class="service-list">
        <h3>Our Services List</h3>
        <p>THE <a href="">[SERVICES]</a> WE’RE OFFERING</p>
    </div>
    <div class="swiper-wrapper">
        <div class="swiper-slide">
            <div class="img-as">
                <img src="logo/counseling.jpeg" alt="">
            </div>
            <div class="details-as">
                <a href="">Counseling</a>
                <p>Fair and ethical recruitment is our top priority by not only protecting our.</p>
            </div>
            <div class="button">
                <a href="counceling.php">check</a>
            </div>
        </div>
        <div class="swiper-slide">
            <div class="img-as">
                <img src="logo/Hiring.jpeg" alt="">
            </div>
            <div class="details-as">
                <a href="recruitment.php">Recruitmeant</a>
                <p>Being one of the leading overseas job placement firms for Nepali professionals we</p>
            </div>
            <div class="button">
                <a href="recruitment.php">check</a>
            </div>
        </div>
        <div class="swiper-slide">
            <div class="img-as">
                <img src="logo/skill.jpeg" alt="">
            </div>
            <div class="details-as">
                <a href="">Skill training</a>
                <p>Industrial skill training is an integral part of the recruitment industry globally. </p>
            </div>
            <div class="button">
                <a href="SkillTraining.php">check</a>
            </div>
        </div>

        <div class="swiper-slide">
            <div class="img-as">
                <img src="logo/orientation.jpeg" alt="">
            </div>
            <div class="details-as">
                <a href="">Orientation</a>
                <p>We have been providing pre-departure orientation to the workers prior to their departure</p>
            </div>
            <div class="button">
                <a href="Orientation.php">check</a>
            </div>
        </div>
        <div class="swiper-slide">
            <div class="img-as">
                <img src="logo/medical.webp" alt="">
            </div>
            <div class="details-as">
                <a href="">Medical Center</a>
                <p>Diagnostic service is a key component of the recruitment industry. Vision Medical Center</p>
            </div>
            <div class="button">
                <a href="Medical.php">check</a>
            </div>
        </div>
    </div>
    <div class="swiper-pagination"></div>
</div>
<div class="next-cont">
    <h1>Gulf Management International Manpower Group- Excellence through recruitment</h1>
    <hr>
</div>
<!-- <footer>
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

</html> -->
<!-- <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="">
    var swiper = new Swiper('.swiper-container', {
        slidesPerView: 3, // Number of slides per view
        spaceBetween: 30, // Space between slides
        loop: true, // Enable loop mode
        pagination: {
            el: '.swiper-pagination', // Pagination container
            clickable: true, // Enable clickable pagination bullets
        },
    });

</script> -->

<?php
include("Mainmenufoot.php")
?>