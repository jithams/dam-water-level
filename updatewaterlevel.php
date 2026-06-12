<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');
header("Access-Control-Allow-Credentials: true");

require_once("r_connectionclass.php");

$obj = new r_connectionClass();
$level_id = $_REQUEST['level_id'];
$date = $_REQUEST['date']; 
$not_time = $_REQUEST['time'];
$level = $_REQUEST['level'];

// Corrected SQL query
$sql = "UPDATE waterdetails SET date='$date', time='$not_time', level='$level' WHERE level_id='$level_id'";

$response = $obj->Manipulation($sql);
echo json_encode($response);
?>
