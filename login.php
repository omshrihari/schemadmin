<?php
require_once('config/db_conn.php');
require_once('core/Admin.php');

$_admin = new Admin("config/schema.json", $conn);

if (@$_SESSION['admin_ses'] == 'hvrs@#p9w84r' . session_id()) {
    header("location:index.php");
}

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    if(!empty($user) && !empty($pass)){
        if($_admin->loginAuth($user, $pass)){
            $_SESSION['admin_ses'] = "hvrs@#p9w84r" . session_id();
            $_SESSION['success'] = "You Are Successfully login";
            header('location:index.php');
        }else{
            $_SESSION['error'] = "Invalid Username or Password.";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include_once "templates/head.php"; ?>
</head>

<body class="pace-top">
    <!-- begin #page-loader -->
    <!-- <div id="page-loader" class="fade show"><span class="spinner"></span></div> -->
    <!-- begin #page-container -->
    <div id="page-container" class="fade show">
        <!-- begin login -->
        <div class="login bg-black animated fadeInDown">
            <!-- begin brand -->
            <div class="login-header">
                <div class="brand">

                    <img src="../uploads/" width="20%" />
                </div>
                <div class="icon">
                    <i class="fa fa-lock"></i>
                </div>
            </div>
            <!-- begin login-content -->
            <div class="login-content" style="background-color: white;">

                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" class="margin-bottom-0">
                    <div class="form-group m-b-20">
                        <input type="text" class="form-control form-control-lg inverse-mode" name="username" placeholder="Username" required />
                    </div>

                    <div class="form-group m-b-20">
                        <input type="password" class="form-control form-control-lg inverse-mode" name="password" placeholder="Password" required />
                    </div>

                    <div class="login-buttons">
                        <button type="submit" name="login" class="btn btn-block btn-lg" style="background:#015fc9; color:white">Sign me in</button>
                    </div>
                </form>
            </div>
            <!-- end login-content -->
        </div>
        <!-- end login -->
    </div>

    <?php include_once "templates/footer.php"; ?>

</body>

</html>