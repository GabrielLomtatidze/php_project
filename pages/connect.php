<?php 
$sever = "localhost";
$user= "root";
$password = "";
$database = "mobile_market";

$connet = mysqli_connect($sever,$user,$password,$database);

mysqli_set_charset($connet,"utf8");

?>