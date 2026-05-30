<?php
include("Mainmenu.php")
?>
    <title>Contact Us</title>
    <link rel="stylesheet" href="contactUs.css">
<body>
    <div class="container">
        <div class="head">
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
                            <button class="dropbtn">Services <i class="fa fa-caret-down"></i></button>
                            <div class="dropdown-content">
                                <a href="employmentCat.php">Employment</a>
                                <a href="demandChart.php">Demand</a>
                                <a href="#">Service 3</a>
                            </div>
                        </div>

                    </ul>
                </div>
            </nav> -->
            <header>
                <div class="header-content">
                    <h2>contact us</h2>
                    <div class="link">
                        <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
                        <a href="##">contact us</a>
                    </div>
                </div>
            </header>
        </div>
    </div>
    <div class="title">
        <h2>Contact Us
            <hr>
        </h2>
        <h1>
            Needs Help? Let’s Get in Touch
        </h1>
    </div>
    
    <section class="address">
        <div class="Feel">
            <h1> Feel free to contact with us any time.</h1>
        </div>
        <form action="./contact_details.php" method="post" class="formsub">
            <div class="contact-details">
                <h2>Contact Details</h2>
                <ul>
                    <li>
                        <p>Gulf Management International Pvt.Ltd</p>
                    </li>
                    <li><strong><i class="fa-regular fa-envelope"></i> Email:</strong>GulfMngmt12@gmail.com</li>
                    <li><strong><i class="fa-solid fa-phone"></i> Phone:</strong> +977-9851007281</li>
                    <li><strong><i class="fa-solid fa-house"> </i> Address:</strong> Gongabu, Kathmandu, Nepal</li>
                </ul>
                <div class="contact-box">
                    <strong> </strong>
                    <p>Help Line: <a href="">+977 9801232117</a></p>
                    <p>Grievance Email: <a href="">grievanceatwsi@gmail.com</a></p>

                </div>
                <div class="button-view-as">
                    <a href="loginform.php" class="view-profile-btn">View Company's Profile</a>
                </div>
            </div>

            <div class="form">
                <input type="text" class="name" name="name" id="Username" placeholder="Enter your full name" oninput="validateUname()">
                <div id="uname-error" style="color: red;"></div>
                <input type="text" class="contact" name="contact" id="number" placeholder="Enter your contact number" oninput="validateNum()">
                <div id="Nw-error" style="color: red;"></div>
                <input type="text" class="email" name="email" id="email" placeholder="Enter your valid email address" oninput="validateEmail()">
                <div id="email-error" style="color: red;"></div>
            </div>
            <div class="textfield">
                <textarea name="textf" id="" cols="20" rows="8" placeholder="Leave some message for us"></textarea>
                <input type="submit" name="btn" value=" send message">
            </div>
        </form>
    </section>
    <section class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7062.833892430327!2d85.312767!3d27.735283!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb18d8bb00bcf1%3A0xb0b865521c12c0dd!2sAsian%20School%20of%20Management%20and%20Technology!5e0!3m2!1sen!2sus!4v1704716041097!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
    <script src="javascript.js"></script>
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
    </footer> -->
    <?php
include("Mainmenufoot.php")
?>