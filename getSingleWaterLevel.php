<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type,Authorization');
header('Content-Type: application/json');
header("Access-Control-Allow-Credentials: true ");
require_once('r_connectionclass.php');
$level_id=$_REQUEST['level_id'];
$sql="select * from waterdetails where level_id='$level_id'";
$obj= new r_ConnectionClass();
$data= $obj->getSingleRow($sql);
echo json_encode($data);