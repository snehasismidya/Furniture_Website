<?php
session_start();
include('database.php');

if (isset($_POST['submit'])) {
    $uemail = mysqli_real_escape_string($con, $_POST['email']);
    $pass = mysqli_real_escape_string($con, $_POST['password']);

    $sql = "SELECT * FROM usertable WHERE email='$uemail'";
    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        //var_dump($data);

        // Compare plain text passwords
        if ( $data['password']===$pass) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['name'] = $data['name'];
            $_SESSION['email'] = $data['email'];

            header('Location: index.php');
            exit();
        } else {
            echo "<script>alert('Password does not match.');window.location.href='login.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.');window.location.href='login.php';</script>";
    }
}
?>
