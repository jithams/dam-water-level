<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type,Authorization');
header('Content-Type: application/json');
header("Access-Control-Allow-Credentials: true ");
require_once('r_connectionclass.php');
$date=$_REQUEST['date'];
$sql="select * from waterdetails where date='$date'";
$obj= new r_ConnectionClass();
$data= $obj->getTable($sql);
echo json_encode($data);