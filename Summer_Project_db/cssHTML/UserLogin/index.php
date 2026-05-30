<?php
function build_calendar($month, $year)
{
    include("connection.php");
    $query = "SELECT * FROM `bookings`";
    $result = mysqli_query($con, $query);

    $bookings = [];
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $bookings[] = $row['Date'] . ' ' . $row['Time'];
            }
        }
    }

    $daysOfWeek = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
    $firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
    $numberDays = date('t', $firstDayOfMonth);
    $dateComponents = getdate($firstDayOfMonth);
    $monthName = $dateComponents['month'];
    $dayOfWeek = $dateComponents['wday'];
    $dateToday = date('Y-m-d');

    $calendar = "<table class='table table-bordered calendar-table'>";
    $calendar .= "<div class='text-center mb-4'><h2>$monthName $year</h2>";
    $calendar .= "<a class='btn btn-primary btn-sm' href='?month=" . date('m', mktime(0, 0, 0, $month - 1, 1, $year)) . "&year=" . date('Y', mktime(0, 0, 0, $month - 1, 1, $year)) . "'><i class='fas fa-arrow-left'></i> </a> ";
    $calendar .= "<a class='btn btn-primary btn-sm' href='?month=" . date('m') . "&year=" . date('Y') . "'><i class='fas fa-calendar-alt'></i> Current Month</a> ";
    $calendar .= "<a class='btn btn-primary btn-sm' href='?month=" . date('m', mktime(0, 0, 0, $month + 1, 1, $year)) . "&year=" . date('Y', mktime(0, 0, 0, $month + 1, 1, $year)) . "'><i class='fas fa-arrow-right'></i></a></div>";

    $calendar .= "<tr>";
    foreach ($daysOfWeek as $day) {
        $calendar .= "<th class='header'>$day</th>";
    }

    $currentDay = 1;
    $calendar .= "</tr><tr>";

    if ($dayOfWeek > 0) {
        for ($k = 0; $k < $dayOfWeek; $k++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $month = str_pad($month, 2, "0", STR_PAD_LEFT);

    while ($currentDay <= $numberDays) {
        if ($dayOfWeek == 7) {
            $dayOfWeek = 0;
            $calendar .= "</tr><tr>";
        }

        $currentDayRel = str_pad($currentDay, 2, "0", STR_PAD_LEFT);
        $date = "$year-$month-$currentDayRel";
        $today = $date == $dateToday ? "today" : "";

        $timeSlots = [
            "09:00:00", "10:00:00", "11:00:00", "12:00:00",
            "13:00:00", "14:00:00", "15:00:00", "16:00:00"
        ];

        $availableSlots = array_diff($timeSlots, array_map(function($booking) use ($date) {
            return explode(' ', $booking)[1];
        }, array_filter($bookings, function($booking) use ($date) {
            return strpos($booking, $date) === 0;
        })));

        if ($date < $dateToday) {
            $calendar .= "<td class='past'><h4>$currentDay</h4><button class='btn btn-danger btn-xs'>N/A</button></td>";
        } elseif (empty($availableSlots)) {
            $calendar .= "<td class='$today'><h4>$currentDay</h4><button class='btn btn-danger btn-xs'>Fully Booked</button></td>";
        } else {
            $calendar .= "<td class='$today'><h4>$currentDay</h4><a href='book2.php?date=$date' class='btn btn-success btn-xs'>Book</a></td>";
        }

        $currentDay++;
        $dayOfWeek++;
    }

    if ($dayOfWeek != 7) {
        $remainingDays = 7 - $dayOfWeek;
        for ($i = 0; $i < $remainingDays; $i++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $calendar .= "</tr>";
    $calendar .= "</table>";

    echo $calendar;
}
?>


    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* .calendar-table,
        .calendar-table td,
        .calendar-table th {
            border: none !important;
        } */
        .calendar-table{
            border: 1px solid black;
        }
        .btn-danger{
            color: white;
            background-color: gray;
            border-radius: 50%;
            font-size: 5px;
        }
        .btn-success{
            border-radius: 50%;
            font-size: 5px;
        }
    </style>
<?php
include("Mainmenu.php")
?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <?php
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
    <?php
include("Mainmenufoot.php")
?>