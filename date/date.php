<?php
$year="2023";
$month="02";
$day="01"; 
$totalday=cal_days_in_month(CAL_GREGORIAN, $month, $year);
$obj=date_create("$year/$month/$day");   
$startDay=date_format($obj,"w");


echo "<table style='border-collapse:collapse;' border=1>";
echo "<tr>";
echo "<th> SUN </th>";
echo "<th> MON </th>";
echo "<th> TUE </th>";
echo "<th> WED </th>";
echo "<th> THU </th>";
echo "<th> FRI </th>";
echo "<th> SAT </th>";
echo "</tr>";
echo "<tr>";
$days=$startDay;
if(!$startDay==0)
{
    echo "<td colspan=$startDay>&nbsp;</td>";
}
for ($i=1; $i <=$totalday ; $i++)
 { 
    if ($days%7==0)
     {
        echo "</tr>";
        echo "<tr>";
    }
    $days++;
    echo "<td>$i</td>";
}
echo "</table>";
?>  