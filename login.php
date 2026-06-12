<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
require_once('r_connectionclass.php');
$obj=new r_connectionClass();
$username=$_REQUEST['username'];
$password=$_REQUEST['password'];
$q="select * from user where username='".$username."' and password='".$password."'";

$user=$obj->GetSingleRow($q);
$responds=array();
//$responds['status']=false;
$responds['utype']='';
if($user !=null){
    $responds['status']=true;
    // $responds['utype']=$user['utype'];
}
echo json_encode($responds);
?>