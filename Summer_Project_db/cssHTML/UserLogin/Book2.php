<?php
include("connection.php");

// Function to check if all time slots are booked for a given date
function areAllTimeSlotsBooked($date, $con)
{
    $query = "SELECT * FROM bookings WHERE Date = '$date'";
    $result = mysqli_query($con, $query);
    
    $timeSlots = array(
        "09:00:00", "10:00:00", "11:00:00", "12:00:00",
        "13:00:00", "14:00:00", "15:00:00", "16:00:00"
    );

    while ($row = mysqli_fetch_assoc($result)) {
        $index = array_search($row['Time'], $timeSlots);
        if ($index !== false) {
            unset($timeSlots[$index]);
        }
    }

    return empty($timeSlots);
}

// Handle form submission
if (isset($_POST['submit'])) {
    // Handle form submission as before
}

// Get date from URL parameter
$date = $_GET['date'] ?? date('Y-m-d');

// Check if all time slots are booked for the selected date
$allBooked = areAllTimeSlotsBooked($date, $con);
?>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <?php
include("Mainmenu.php")
?>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <h2 class="text-center">Book Appointment</h2>
                <?php
                if (isset($_GET['date'])) {
                    $date = $_GET['date'];
                } else {
                    $date = date('Y-m-d');
                }
                ?>
                <?php if (!$allBooked) { ?>
                    <!-- Form fields -->
                <form action="book2.php" method="post">
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="text" class="form-control" id="date" name="date" value="<?php echo $date; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="time">Time</label>
                        <select class="form-control" id="time" name="time" required>
                            <option value="09:00:00">09:00 AM</option>
                            <option value="10:00:00">10:00 AM</option>
                            <option value="11:00:00">11:00 AM</option>
                            <option value="12:00:00">12:00 PM</option>
                            <option value="13:00:00">01:00 PM</option>
                            <option value="14:00:00">02:00 PM</option>
                            <option value="15:00:00">03:00 PM</option>
                            <option value="16:00:00">04:00 PM</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="Username" name="Username" required oninput="validateUname()">
                        <div id="uname-error" style="color: red;"></div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required oninput="validateEmail()">
                        <div id="email-error" style="color: red;"></div>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" required oninput="validateNum()">
                        <div id="Nw-error" style="color: red;"></div>
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Book</button>
                </form>
                <?php } else { ?>
                    <div class="alert alert-info" role="alert">
                    <!-- All time slots for this date are booked. -->
                </div>
                <?php } ?>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    include('connection.php');
                    
                    $date = $_POST['date'];
                    $time = $_POST['time'];
                    $name = $_POST['Username'];
                    $email = $_POST['email'];
                    $phone = $_POST['phone'];
                    

                    $query = "SELECT * FROM bookings WHERE Date = '$date' AND Time = '$time'";
                    $result = mysqli_query($con, $query);

                    if (mysqli_num_rows($result) == 0) {
                        $query = "INSERT INTO bookings (Name, Email, Date, Time,phone,Status) VALUES ('$name', '$email', '$date', '$time','$phone','pending')";
                        $result = mysqli_query($con, $query);
                    
                        if ($result) {
                            echo "<div class='alert alert-success mt-3'>Booking successfully created for $date at $time.</div>";
                        } else {
                            echo "<div class='alert alert-danger mt-3'>There was an error while booking. Please try again.</div>";
                        }
                    }  else {
                        echo "<div class='alert alert-danger mt-3'>This time slot is already booked. Please select another time.</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <script src="javascript.js"></script>
    <?php
include("Mainmenufoot.php")
?>
