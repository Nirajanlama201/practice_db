<?php
if (isset($_GET['date'])) {
    $date = $_GET['date'];
}

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $query = "INSERT INTO `bookings`(`FName`, `Email`, `Date`) VALUES ('$name','$email','$date')";
    include('connection.php');
    $result = $result = mysqli_query($con, $query);
    echo "success";
    $msg = "<div class='alert alert-success'>Booking successful<?div>";
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <h1 class="text-center">Book for date:<?php echo date('m/d/y', strtotime($date)); ?></h1>
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <?php echo isset($msg) ? $msg : ''; ?>
                <form action="" method="post" autocomplete="off">
                    <div class="form-group">
                        <label for="">Name</label>
                        <input type="text" class="form-control" name="name">
                    </div>
                    <div class="form-group">
                        <label for="">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                    <button class="btn btn-primary" type="submit" name="submit">submit</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>