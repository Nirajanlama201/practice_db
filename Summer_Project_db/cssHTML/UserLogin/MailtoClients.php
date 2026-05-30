


<?php
$id = $_GET['id'];
$query = "SELECT * FROM `apply_job_db` where id=$id";
include("connection.php");
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$email = $row['Email'];
$name = $row['FullName'];
$email = $row['Email'];
?>

    <title>Send Mail</title>
    <link rel="stylesheet" href="sendMail.css">

    <style>
       .emailHead{
        height: 40px;
        text-align: center;
        font-size: 25px;
        font-weight: 600;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.8);
        width: 400px;
        margin: 30px auto;
        border-radius: 10px;

       }
    </style>
    <?php
include('menu.php');
?>
<div class="box">

</div>
    <div class="form-container">
        <form action="sendToClients.php" method="post">
            <div class="emailHead">
                <span>Email</span>
            </div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value=<?php echo $email; ?> required>
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="10" required>Congratulation Mr/Mrs <?php echo $name; ?>.You have booked place for <?php echo $row['Message']; ?>. 
            We would love to request you to visit our office tomorrow with Your passport and legal documents for further processing.
             Gulf Management International Pvt.Ltd family is enthusiastic to embark your career endeavour and walk through  your prosperous future.
            Thank You!.</textarea>

            <button type="submit" name="send">Send</button>
        </form>
    </div>
</body>

</html>