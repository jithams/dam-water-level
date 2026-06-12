<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type,Authorization');
header('Content-Type: application/json');
header("Access-Control-Allow-Credentials: true ");
require_once('r_connectionclass.php'); 
$obj=new r_connectionclass();
$level_id=$_REQUEST['levelid'];

$sql="delete from waterdetails where level_id='".$level_id."'";
$res = $obj-> Manipulation($sql);
echo json_encode($res);
?>