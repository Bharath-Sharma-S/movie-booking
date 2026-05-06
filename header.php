<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>


<!-- Page Preloader -->
<div id="preloder">
    <div class="loader"></div>
</div>

<!-- Offcanvas Menu -->
<div class="offcanvas-menu-overlay"></div>
<div class="offcanvas-menu-wrapper">
    <div class="offcanvas__option">
        <div class="offcanvas__links">

            <?php if (!isset($_SESSION['uname'])) { ?>
                <a href="login_form.php">Sign in</a>
                <a href="register_form.php">Register</a>
                <a href="admin/login.php" style="color:yellow;">Admin Login</a>
            <?php } else { ?>
                <a href="logout.php">Logout</a>
            <?php } ?>

        </div>
    </div>
    <div id="mobile-menu-wrap"></div>
</div>

<!-- Header Section -->
<header class="header">

    <!-- TOP BAR -->
    <div class="header__top">
        <div class="container">
            <div class="row">

                <div class="col-lg-6 col-md-7"></div>

                <div class="col-lg-6 col-md-5">
                    <div class="header__top__right">
                        <div class="header__top__links">

<?php
if (isset($_SESSION['uname'])) {

    $uname = $_SESSION['uname'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE username='$uname'");

    if ($row = mysqli_fetch_array($result)) {

        if ($row['image'] == '') {
            echo '<img src="image/img_avatar.png" class="avatar" width="35">';
        } else {
            echo '<img src="admin/image/'.$row["image"].'" class="avatar" width="35">';
        }
    }
?>

    <span>Hi <?php echo $_SESSION['uname']; ?></span>
    <a href="logout.php">Logout</a>

<?php } else { ?>

    <a href="login_form.php">Sign in</a>
    <a href="register_form.php">Register</a>

    <!-- ✅ ADMIN LOGIN -->
    <a href="admin/login.php" style="color: yellow; font-weight:bold;">
        Admin Login
    </a>

<?php } ?>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- MAIN HEADER -->
    <div class="container">
        <div class="row">

            <!-- LOGO -->
            <div class="col-lg-3 col-md-3">
                <div class="header__logo">
                    <a href="index.php">
                        <img src="img/logo.png" alt="logo">
                    </a>
                </div>
            </div>

            <!-- MENU -->
            <div class="col-lg-9 col-md-9">
                <nav class="header__menu mobile-menu">
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="allmovie.php">All Movie</a></li>
                        <li><a href="about.php">About US</a></li>
                        <li><a href="feedback.php">Feedback</a></li>
                        <li><a href="contact.php">Contacts</a></li>

                        <!-- ✅ ADMIN MENU -->
                        <li><a href="admin/login.php">Admin</a></li>
                    </ul>
                </nav>
            </div>

        </div>

        <div class="canvas__open">
            <i class="fa fa-bars"></i>
        </div>
    </div>

</header>
