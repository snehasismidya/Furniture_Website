<?php
include('database.php');

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    if($password != $confirmpassword){
        echo "<script>alert('Passwords do not match');window.location='register.php';</script>";
        exit();
    }

    $check = mysqli_query($con, "SELECT * FROM usertable WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered');window.location='register.php';</script>";
        exit();
    }

    $sql = "INSERT INTO usertable(name,email,password,confirmpassword)
            VALUES('$name','$email','$password','$confirmpassword')";

    if(mysqli_query($con, $sql)){
        header("Location: login.php");
        exit();
    }else{
        echo mysqli_error($con);
    }
}
?>