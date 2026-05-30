
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="calendar.css">
    <style>
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php
                // $dateComponents = getdate();
                // $month = $dateComponents['mon'];
                // $year = $dateComponents['year'];
                // echo build_calendar($month, $year);

                $dateComponents = getdate();
                if (isset($_GET['month']) && isset($_GET['year'])) {
                    $month = $_GET['month'];
                    $year = $_GET['year'];
                } else {
                    $month = $dateComponents['mon'];
                    $year = $dateComponents['year'];
                }
                echo build_calendar($month, $year);



                ?>
            </div>
        </div>
    </div>
</body>

</html>

<?php
function build_calendar($month, $year)
{
    $query = "SELECT * FROM `bookings`";
    include("connection.php");
    $result = mysqli_query($con, $query);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $bookings[] = $row['Date'];
            }
        }
    }
    //first of all we'll create an array containing names of all days in a week.
    $daysOfWeek = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');

    // Then we'll get the first day of the month  that is in the argument of this function
    $firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);

    // Now getting the number of days this month contains
    $numberDays = date('t', $firstDayOfMonth);

    //getting some information about the first day of this month
    $dateComponents = getdate($firstDayOfMonth);

    // getting the name of month 
    $monthName = $dateComponents['month'];

    // getting  the index vlaue of  0-6 of the first day of this month
    $dayOfWeek = $dateComponents['wday'];

    //getting the current date
    $dateToday = date('Y-m-d');

    // Now creating html table
    $calendar = "<table border=1 cellspacing=0 class='table table-bordered'>";
    $calendar .= "<center><h2>$monthName $year </h2>";

    $calendar .= "<a class=btn btn-xs btn-primary' href=?month=" . date('m', mktime(0, 0, 0, $month - 1, 1, $year)) . "&year=" . date('Y', mktime(0, 0, 0, $month - 1, 1, $year)) . ">previous month</a>";
    $calendar .= "<a class=btn btn-xs btn-primary' href=?month=" . date('m') . "&year=" . date('Y') . ">Current month</a>";
    $next_month = date('m', mktime(0, 0, 0, $month + 1, 1, $year));
    $next_year = date('Y', mktime(0, 0, 0, $month + 1, 1, $year));
    $calendar .= "<a class='btn btn-xs btn-primary' href='?month=" . $next_month . "&year=" . $next_year . "'>Next Month</a></center><br>";



    $calendar .= "<tr>";

    // creating calendar header
    foreach ($daysOfWeek as $day) {
        $calendar .= "<th class='header'>$day</th>";
    }

    $currentDay = 1;
    $calendar .= "</tr><tr>";

    // the variables  $dayOfWeek will make sure that there must be only 7 columns
    if ($dayOfWeek > 0) {
        for ($k = 0; $k < $dayOfWeek; $k++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    // initiating the day counter

    // Getting the month number
    $month = str_pad($month, 2, "0", STR_PAD_LEFT);

    while ($currentDay <= $numberDays) {
        // if seventh column (saturday) reached , start new row
        if ($dayOfWeek == 7) {
            $dayOfWeek = 0;
            $calendar .= "</tr><tr>";
        }


        $currentDayRel = str_pad($currentDay, 2, "0", STR_PAD_LEFT);
        $date = "$year-$month-$currentDayRel";

        $dayname = strtolower(date('l', strtotime($date)));
        $eventNum = 0;

        $today = $date == ('Y-m-d') ? "today" : "";


        if ($date <  $dateToday) {
            $calendar .= "<td><h4>$currentDay</h4><button class='btn btn-danger btn-xs'>N/A</button>";
        } elseif (in_array($date, $bookings)) {
            $calendar .= "<td class='$today'><h4>$currentDay</h4><button class='btn btn-danger btn-xs'>Already Booked</button>";
        } else {
            $calendar .= "<td class='$today'><h4>$currentDay</h4><a href='book.php?date=".$date."' class='btn btn-success btn-xs'>Book</a>";
        }

        $calendar .= "</td>";

        //Incrementing the counters
        $currentDay++;
        $dayOfWeek++;
    }


    // completing the row of the last week in month, if necessary
    if ($dayOfWeek != 7) {
        $remainingDays = 7 - $dayOfWeek;
        for ($i = 0; $i < $remainingDays; $i++) {
            $calendar .= "<td></td>";
        }
    }
    $calendar .= "</tr>";
    $calendar .= "</table>";

    echo $calendar;
}
?>
