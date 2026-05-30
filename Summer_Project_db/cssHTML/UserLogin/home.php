<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="all.css">
    <link rel="stylesheet" href="home.css">
    <title>Home</title>
    <style>
        .fade-out {
            opacity: 0.1;
            transition: 0.9s ease-in;
        }
    </style>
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
                <li><a href="AboutUS.php" onclick="home()">About</a></li>
                <li><a href="recruitment.php">Recruitmeant</a></li>
                <li><a href="contactUs.php">contact</a></li>
                <div class="login">
                    <a href="loginform.php">login</a>
                </div>

            </ul>
        </div>
    </nav>
    <div class="container_video">
        <video autoplay loop muted plays-inline class="video-play">
            <source src="image/himalays.MOV" type="video/mp4">
        </video>
        <div class="content">
            <h2>Gulf Management International PVT.Ltd</h2>
            <a href="">explore</a>
        </div>
    </div>
    <div class="main-container">
        <div class="profileDes">
            <div class="textD">
                <h3>About Gulf Management </h3>
                <h2>A SHORT INTRODUCTION ABOUT OUR COMPANY</h2>
                <p>Gulf Management International Pvt. Ltd is a renowned foreign employment recruiting a company and one
                    of the leading manpower agency in Nepal. It supplies manpower of different skill levels to different
                    countries of Middle East and Malaysia that are legally permitted by the Government of Nepal for
                    foreign employment.</p>
                <div class="scroll">
                    <div class="status">
                        <div class="image">
                            <img src="image/mission.jpeg" alt="">
                        </div>
                        <div class="nes">
                            <h1>Our Mission</h1>
                            <p>To build long term relationships with our customers and clients, and provide exceptional
                                customer services by pursuing business through innovation and advanced technology.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="status">
                        <div class="image">
                            <img src="logo/vision.jpeg" alt="">
                        </div>
                        <div class="nes">
                            <h1> Our Vision</h1>
                            <p>To provide quality services that exceeds the expectation of our esteemed customers.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="status">
                        <div class="image">
                            <img src="logo/values.png" alt="">
                        </div>
                        <div class="nes">
                            <h1>Company Values</h1>
                            <p>We believe in treating our customers with respect and faith. We grow through creativity,
                                invention and innovation. We integrate honesty, integrity and business ethics into all
                                aspects
                                of our business functioning.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="status">
                        <div class="image">
                            <img src="logo/service.png" alt="">
                        </div>
                        <div class="nes">
                            <h1>Core Services</h1>
                            <p>Executive Search (head hunting potential high caliber candidates). Foreign Manpower
                                Consultancy.
                                Extensive training services for hospitality and security sectors. Job orientations &
                                counselling
                                to the candidates. Verbal reference checks and skills tests.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="status">
                        <div class="image">
                            <img src="logo/strategy.png" alt="">
                        </div>
                        <div class="nes">
                            <h1>Company Strategy</h1>
                            <p>To be a leader in the foreign employment consultant by providing enhanced services,
                                relationship
                                and profitability. To be acknowledged as a term of recruitment professionals with the
                                expertise
                                to consistently facilitate an optimum result for both our clients and candidates.</p>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
        </div>
        <div class="profileImg">
        </div>
    </div>
    <div class="container">
        <div class="textSEC">
            <h2>For Employers
                <hr>
            </h2>
            <h1>We Equally Value All Our Employers</h1>
            <p>When you recruit the Nepalese Employees for your country, please go through the following links
                for the proper documentations. Required Documents may vary depending upon the country policies.</p>
        </div>
        <div class="main">
            <div class="box box_1">
                <img src="logo/demandicon.jpeg" alt="">
                <a href="demand.php">Demand letter</a>
            </div>
            <div class="box">
                <img src="logo/legal-law-attorney.jpg" alt="">
                <a href="powerOfattorney.php">Power of attorney</a>
            </div>
            <div class="box">
                <img src="logo/signing-contract.jpg" alt="">
                <a href="EmploymentContract.php">Employment contract</a>
            </div>
            <div class="box">
                <img src="logo/Guarantee.jpeg" alt="">
                <a href="">Guarantee letter</a>
            </div>
            <div class="box">
                <img src="logo/collaboration.jpg" alt="">
                <a href="">Agency agreement</a>
            </div>

        </div>
    </div>
    <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
        <div class="DEM">
            <h3>Current Demands</h3>
            <H2>Our demands are posted here and displayed them as per Government Rules.</H2>
        </div>
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="10000">
                <img src="demandPic/Image 1.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item" data-bs-interval="2000">
                <img src="demandPic/Image3.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="demandPic/Image5.jpg" class="d-block w-100" alt="...">
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <div class="main-docs-div">
        <div class="head-section">
            <p class="Our-num">Fact & Figures</p>
            <h1>From our Experiance</h1>
        </div>
        <div class="section-box-div">
            <div class="section1 divBox">
                <img src="logo/hand-help-logo.jpg" alt="">
                <span>+350K</span>
                <h3>People Helped</h3>
                <p>We have assisted over 3 lakhs people to reach their destination of work with their suitable skills
                </p>
            </div>
            <div class="section2 divBox">
                <img src="logo/deploymentcir.jpeg" alt="">
                <span>+800K</span>
                <h3>Deployments</h3>
                <p>We have sent thousands of job seekers to work in a different country under contractual agreements.
                </p>
            </div>
            <div class="section3 divBox">
                <img src="logo/valued-clients.jpeg" alt="">
                <span>+950</span>
                <h3>Valued clients</h3>
                <p>Valued clients have established a strong sense of trust in the company and its offerings.

                </p>
            </div>
            <div class="section4 divBox">
                <img src="logo/Awards.jpeg" alt="">
                <span>+100</span>
                <h3>Awards and Recognition</h3>
                <p>These are awards given to the agency for its outstanding performance, innovation, or leadership in the field of foreign employment recruitment and placement.</p>
            </div>
        </div>
    </div>


    <div class="content">
        <h1>Why choose us?</h1>
        <div class="br_content">
            <div class="iso">
                <img src="image/recruit.png" alt="">
                <h2>Leading Recruitment Agency Nepal</h2>
            </div>
            <div class="iso">
                <img src="image/iso2.png" alt="">
                <h2>We Are Professionals</h2>
            </div>
            <div class="iso">
                <img src="image/iso3.jpg" alt="">
                <h2>An Earned Goodwill In The Region</h2>
            </div>
            <div class="iso">
                <img src="image/iso.png" alt="">
                <h2>An ISO Certified & Licensed Company</h2>
            </div>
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
    <script>
const home = (event) => 
    {
        event.preventDefault();
        document.body.classList.add('fade-out');
        setTimeout(function () {
            window.location.href = "../home/home.php";
        }, 9000);

        setTimeout(function ()
    {
        document.body.classList.remove('fade-out');
    },9000)

    }
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>

</html>