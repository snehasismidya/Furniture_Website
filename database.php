<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "exos";
global $con;
$con = mysqli_connect($server,$user,$pass,$db);
// if($con){
//     echo "success";
// }
// else{
//     die("Error".mysqli_connect_error());
// }

// ?>