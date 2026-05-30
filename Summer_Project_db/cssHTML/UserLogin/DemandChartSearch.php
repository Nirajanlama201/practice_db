    <?php
include("Mainmenu.php")
?>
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
                if (isset($_POST['submit'])) {
                    $search = $_POST['search'];
                    $select_query = "SELECT * FROM `photo_tbl` where ID like '%$search%' or FName like '%$search%' or Country like '%$search%'";
                    include('connection.php');
                    $result = mysqli_query($con, $select_query);
                    if ($result) {
                        if (mysqli_num_rows($result) > 0) {

                            while ($row = mysqli_fetch_assoc($result)) {
                                $id= $row['ID'];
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
                                <a href='menu2.php?id=$id'>Browse job/ Apply job</a>
                                </div>
                                </div>
                                ";
                            }
                        }else{
                            echo '<h2> Data not Found</h2>';
                        }
                    }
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