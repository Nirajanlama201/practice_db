<?php
include("Mainmenu.php")
?>

<title>Demands</title>
<link rel="stylesheet" href="demandChart.css">

<body>
    <div class="head-main">
        <header>
            <div class="header-content">
                <h2>DEMANDS</h2>
                <div class="link">
                    <a href="home.php">home</a><i class="fa-solid fa-arrow-right"></i>
                    <a href="##">Demands</a>
                </div>
            </div>
        </header>


        <div class="title-pic">
            <div class="search_container">
                <form action="DemandChartSearch.php" method="post">
                    <input type="text" placeholder="search data" name="search">
                    <button class="btn" name="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
            <div class="main-box">
                <?php
                $select_query = "SELECT * FROM `photo_tbl` order by rand() limit 0,5";
                include('connection.php');
                $result = mysqli_query($con, $select_query);
                while ($row = mysqli_fetch_assoc($result)) {
                    $Name = $row['FName'];
                    $Country = $row['Country'];
                    $Demand_Image = $row['Photo'];
                    echo "
                        <div class='card'>
                                <div class='image'>
                                    <img src='imageUpload/$Demand_Image' alt=''>
                                    <p>$Name</p>
                                </div>
                                <div class='description-wrapper'>
                                            <div class='description'>
                                                <span class='title-job'><strong>Country:</strong></span>
                                                <span class='desc-jub'>$Country</span>
                                            </div>
                                            <div class='description'>
                                                <span class='title-job'><strong>Manpower:</strong></span>
                                                <span class='desc-jub'><a href='home.php'>Gulf Management international PVT.LTD</a></span>
                                            </div>
                                </div>
                                <div class='apply'>
                                    <a href='menu2.php?id=$row[ID]'>Browse job/ Apply job</a>
                                </div>
                        </div>
                ";
                }
                ?>
            </div>
        </div>

        <div class="recruitment-as">
            <div class="title-two">
                <h1>OUR <a href="recruitment.php">[RECRUITMENT]</a> PROCEDURE</h1>
            </div>
            <img src="logo/recruitment-process.jpeg" alt="">
        </div>
        <?php
        include("Mainmenufoot.php")
        ?>