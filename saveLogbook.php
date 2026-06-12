<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type,Authorization');
header('Content-Type: application/json');
header("Access-Control-Allow-Credentials: true ");

if($_SERVER['REQUEST_METHOD']=='POST'){
   require_once("r_connectionclass.php");
   $obj=new r_connectionclass();
   $date=$_REQUEST['date'];
   $time=$_REQUEST['time'];
   $level=$_REQUEST['level'];
    $sql="insert into waterdetails(date,time,level) values ('$date','$time','$level')";
    $result=$obj->Manipulation($sql);
    echo json_encode($result);
}

?>