<?php
date_default_timezone_set("Asia/Manila"); // ensure correct PH time
include "config.php"; // your DB connection

$employee_id = $_POST['employee_id'] ?? '';
$employee_name = $_POST['employee_name'] ?? '';

if(!$employee_id || !$employee_name){
    exit("All fields required");
}

$date = date("Y-m-d");
$time = date("H:i:s"); // current server time

// Check if employee already Time-In today
$check = mysqli_query($conn, "SELECT * FROM dtr WHERE employee_id='$employee_id' AND dtr_date='$date'");
$row = mysqli_fetch_assoc($check);

if(!$row){
    // First time today = Time-In
    $status = ($time > "08:00:00") ? "Late" : "OnTime";
    mysqli_query($conn, "INSERT INTO dtr (employee_id, employee_name, dtr_date, time_in, status) 
                         VALUES ('$employee_id', '$employee_name', '$date', '$time', '$status')");
    echo "Time-In recorded at $time";
    

} else {
    // Already has time_in but no time_out = Time-Out
    if($row['time_out']){
        echo "You already timed out today!";
    } else {
        $hours = round((strtotime($time) - strtotime($row['time_in'])) / 3600, 2);
        mysqli_query($conn, "UPDATE dtr SET time_out='$time', total_hours='$hours' WHERE dtr_id=".$row['dtr_id']);
        echo "Time-Out recorded at $time. Total hours: $hours";
    }
}
?>
