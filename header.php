<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include_once "database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EXOS</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- <link href="../../cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> -->
    <link href="css/tiny-slider.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> 
</head>
<body>
    <!-- Navbar -->
    <nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

<div class="container">
    <a class="navbar-brand" href="index.html">EXOS</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsFurni">
        <!-- Navigation Links -->
<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
<li class="nav-item">
<a id="nav-home" class="nav-link" href="index.php">Home</a>
</li>
<li class="nav-item">
<a id="nav-shop" class="nav-link" href="shop.php">Shop</a>
</li>
<li class="nav-item">
<a id="nav-about" class="nav-link" href="about.php">About us</a>
</li>
<li class="nav-item">
<a id="nav-services" class="nav-link" href="services.php">Services</a>
</li>
<li class="nav-item">
<a id="nav-contact" class="nav-link" href="contact.php">Contact us</a>
</li>
<?php
if(!isset($_SESSION['name']))
{
?>
<li><a class="nav-link" href="login.php">Login</a></li>
<li><a class="nav-link" href="register.php">Register</a></li>
<?php
}
else
{
?>
<li><a class="nav-link" href="logout.php">Logout</a></li>

<?php
}
?>


 <li><a class="nav-link" href="cart.php"><img src="images/cart.svg"></a></li>

<?php
$navImage = "uploads/profile/default.png";

if (isset($_SESSION['user_id'])) {

    $navUserId = $_SESSION['user_id'];

  $navImage = "uploads/profile/default.png";

if (isset($_SESSION['user_id']) && isset($con)) {

    $navUserId = (int)$_SESSION['user_id'];

    $navResult = mysqli_query($con, "SELECT profile_image FROM usertable WHERE id='$navUserId'");

    if ($navResult) {

        $navRow = mysqli_fetch_assoc($navResult);

        if (!empty($navRow['profile_image']) &&
            file_exists("uploads/profile/".$navRow['profile_image'])) {

            $navImage = "uploads/profile/".$navRow['profile_image'];
        }
    }
}
}
?>

<li class="nav-item">
    <a class="nav-link" href="profile.php">
        <img src="<?php echo $navImage; ?>"
             style="width:42px;
                    height:42px;
                    border-radius:50%;
                    object-fit:cover;
                    border:2px solid #fff;">
    </a>
</li>
</ul>


        <!-- <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
            <li><a class="nav-link" href="login.php"><img src="images/user.svg"></a></li>
            <li><a class="nav-link" href="cart.php"><img src="images/cart.svg"></a></li>
            <i class="fa fa-th-large text-white h3" aria-hidden="true"></i>

        </ul> -->
        <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-5">
            <!-- <li><a class="nav-link" href="order_confirmation.php"><img style = " height:33px;margin-top:5px;" src="images/ore.svg"></a></li> -->
            <!-- <i class="fa fa-th-large text-white h3" aria-hidden="true"></i> -->
        </ul>
    </div>
</div>
    
</nav>