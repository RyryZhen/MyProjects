<?php
include "config.php";
$id = $_POST['id'];
mysqli_query($conn,"DELETE FROM dtr WHERE dtr_id='$id'");
?>
