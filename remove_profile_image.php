<?php
session_start();
include "database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id=$_SESSION['user_id'];

$result=mysqli_query($con,"SELECT profile_image FROM usertable WHERE id='$user_id'");
$user=mysqli_fetch_assoc($result);

if($user['profile_image']!="default.png"){

    $old="uploads/profile/".$user['profile_image'];

    if(file_exists($old)){
        unlink($old);
    }

}

mysqli_query($con,"
UPDATE usertable
SET profile_image='default.png'
WHERE id='$user_id'
");

$_SESSION['profile_image']="default.png";

header("Location: profile.php");
exit();
?>