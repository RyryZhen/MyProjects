<?php
date_default_timezone_set("Asia/Manila");
include "config.php";

$id = $_POST['dtr_id'];
$time_in = $_POST['time_in'];
$time_out = $_POST['time_out'];

// CONVERT TO TIMESTAMPS
$time_in_ts = strtotime($time_in);
$time_out_ts = strtotime($time_out);

// VALIDATION
if($time_out_ts < $time_in_ts){
    echo "Time-Out cannot be earlier than Time-In";
    exit;
}

// COMPUTE TOTAL HOURS
$hours = round(($time_out_ts - $time_in_ts)/3600, 2);

// STATUS LOGIC
$status = ($time_in_ts > strtotime("08:00:00")) ? "Late" : "On Time";

// UPDATE DATABASE
mysqli_query($conn,"
    UPDATE dtr SET
    time_in='$time_in',
    time_out='$time_out',
    total_hours='$hours',
    status='$status'
    WHERE dtr_id='$id'
");

echo "DTR record updated successfully";
?>
