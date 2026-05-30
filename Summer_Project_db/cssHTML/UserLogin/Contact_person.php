<?php
include('menu.php');
?>
<?php
$id=$_GET['id'];
$query="SELECT * FROM `foot_email_tbl` where id=$id";
include("connection.php");
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$email = $row['email'];
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Mail</title>
    <link rel="stylesheet" href="sendMail.css">
</head>
<body>
    <div class="form-container">
        <form action="send.php" method="post">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" oninput="validateEmail()" value=<?php echo $email; ?>  required>
            <div id="email-error" style="color: red;"></div>
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required>
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
            <button type="submit" name="send">Send</button>
        </form>
    </div>
    <script src="javascript.js"></script>

</body>

</html>