<?php 
$id = $_GET['id'];
$q = "SELECT * FROM `photo_tbl` WHERE id=$id";
$con = mysqli_connect('localhost', 'root', '');
$db = mysqli_select_db($con, "summer_project_db");
$result = mysqli_query($con, $q);
$data = mysqli_fetch_array($result, MYSQLI_ASSOC);
?>
<?php
include("Mainmenu.php")
?>

    
    <link rel="stylesheet" href="requirements.css">
<body>
    <div class="jobdescription">
        <div class="reqDocs">
            <div class="illus">
                <h1><?php echo $data['FName']; ?></h1>
                <p><span>Company Name:</span><?php echo $data['CompanyName']; ?></p>
                <p><span>Required No:</span><Strong>Male :</Strong><?php echo $data['Male']; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<strong>Female:</strong> <?php echo $data['Female']; ?></p>
                <p><span>Minimum Qualification:</span> SLC</p>
            </div>
            <img src="demandPic/cook.jpeg" alt="">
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
        <div class="apply-link">
            <a href="Formapply.php?id=<?php echo $id; ?>"><button class="view-profile-btn">Apply Job</button></a>
        </div>
    </div>
    <?php
include("Mainmenufoot.php")
?>