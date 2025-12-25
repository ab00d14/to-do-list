<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <?php
    $title = "register";
    include "head.php";
    ?>
<body class="bodyone">

<?php include "nav.php"; ?>

 <div class="mid-section"> 
<div id="alert-box"></div>

<div class="form">
<form id="signup-form" method="POST" action="" class="sub-form">
    <div class="upper-form">
        <h2>Create Account</h2>
        <label for="name">Name</label>  
        <input type="text" name="name" required placeholder="Enter your name">  

        <label for="username">Username </label>  
        <input type="text" name="username" id="username" required placeholder="Enter your username" >  
        
        

        <label for="password">Password </label>  
        <input type="password" name="password" required placeholder="Enter your password">  

        <label for="confirm_password">Confirm Password</label>
        <input type="password" name="confirm_password" required placeholder="Confirm your password">



           <!-- عرض رسالة الخطأ لاسم المستخدم -->
        <?php
        if (isset($_SESSION['username_error'])) {
            echo '<p id="username-error" style="color: red;">' . htmlspecialchars($_SESSION['username_error']) . '</p>';
            unset($_SESSION['username_error']);

        }
        ?>
        <!-- Error message will be displayed here -->
        <span id="error-message" style="color: red; display: grid;text-align: center;width: 250px;"></span>

        <div class="btn">
            <button type="submit">Sign Up</button>
        </div>
    </div>
    <div class="bottom-form">
        <div class="no-account">Already have an account?</div>
        <a href="login.php" class="signav">Login</a>
    </div>
</form>
</div> 
</div>
<br> <br> <br> <br> <br> <br>
<?php include "footer.php"; ?>

<script src="js/register.js"></script>
</body>
</html>
