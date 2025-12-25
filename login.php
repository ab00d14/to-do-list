
<?php
// هذه صفحة تسجيل الدخول  
// اتصال ب قواعد البيانات
session_start();
include "conniction.php";

// ====== معالجة تسجيل الدخول (AJAX) ======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    header('Content-Type: application/json');
    
    $username = $_POST['username'];
    $password = $_POST['password'];

      // فحص المدخلات
    if (empty($username) || empty($password)) {
        echo json_encode(["status" => "error", "message" => " يجب تعبئة جميع الحقول"]);
        exit;
    }
    
    // البحث عن المستخدم
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? ");
    $stmt->execute([$username]);

    // إذا وجد الحساب
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();

        // التحقق من كلمة المرور باستخدام password_verify
        if (password_verify($password, $user['password'])) {

              // التحقق من حالة الموافقة
            if ($user['is_approved'] == 0) {
                echo json_encode(["status" => "error", "message" => "❌ الحساب غير مفعل، يرجى من المسؤول الموافقة على حسابك"]);
                exit;
            }

            // تخزين بياناته في السيشن
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin']; // تخزين صلاحية المسؤول

            // تحقق إذا كان المستخدم مسؤولًا
            if ($user['is_admin'] == 1) {
                // إذا كان المستخدم مسؤولًا، تحويله إلى لوحة التحكم
                echo json_encode(["status" => "success", "message" => "تم الدخول كمسؤول", "redirect_url" => "admin_dashboard.php"]);
                exit;
            } else {
                // إذا لم يكن المستخدم مسؤولًا، تحويله إلى صفحة المستخدم
                echo json_encode(["status" => "success", "message" => "تم الدخول كمستخدم عادي", "redirect_url" => "user.php"]);
                exit;
            }
        } else {
            // إذا كانت كلمة المرور غير صحيحة
            echo json_encode(["status" => "error", "message" => " كلمة المرور غير صحيحة"]);
            exit;  // إضافة exit لضمان إنهاء الاستجابة
        }
    } else {
        // إرجاع رسالة خطأ في حال عدم تطابق المدخلات
        echo json_encode(["status" => "error", "message" => " اسم المستخدم غير موجود"]);
        exit;  // إضافة exit لضمان إنهاء الاستجابة
    }
}
?>



<!DOCTYPE html>
<html lang="en">

    <?php
    $title = "login";
    include "head.php";

  
    ?>
<body class="bodyone">

    <?php include "nav.php" ?>
    
    <br><br><br>
    
    <div class="mid-section">

    <div id="alert-box"></div>

    <div class="form">
    <form method="POST" action="" class="sub-form" id="login-form">
        <div class="upper-form">
        <h2>Login form</h2>

        

        <label for="username">Username </label>  <br>
        <input type="text" id="username" name="username"  placeholder="Enter your username">  <br>
        <label for="password">Password </label>  <br>
        <input type="password" id="password" name="password"  placeholder="Enter your password">  <br>
        
        <div class="btn">
            <button type="submit">Login</button>
        </div>
        </div>
        <div class="bottom-form">
            <div class="no-account"> Don't have an account?  </div> 
            <a href="register.php" class="signav">Sign up</a>
        </div>
    </form>

 </div>

 </div>



    <?php include "footer.php" ?>
    <script src="js/login.js"></script>

</body>
</html>