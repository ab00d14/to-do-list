<?php

session_start();
include "conniction.php";

// ====== حماية صفحة الأدمن ======
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit;
}


// تسجيل الخروج قبل أي HTML
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}


// ====== جلب جميع المستخدمين ======
$stmt = $pdo->prepare("SELECT * FROM users ORDER BY id ASC");
$stmt->execute();
$users = $stmt->fetchAll();

// ====== إضافة مستخدم ======
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm_password']);
    $is_admin = isset($_POST['is_admin']) ? 1 : 0;

    if ($password !== $confirm) {
        $_SESSION['error_message1'] = "❌ كلمة المرور غير متطابقة";
        header("Location: admin_dashboard.php#add-user");
        exit;
    }

    if (empty($username) || empty($password) || empty($confirm)) {
        $_SESSION['error_message1'] = "❌ جميع الحقول مطلوبة";
        header("Location: admin_dashboard.php#add-user");
        exit;
    }

    if(strlen($username) < 3){
        $_SESSION['error_message1'] = "❌ اسم المستخدم يجب أن يكون أكثر من 3 أحرف";
        header("Location: admin_dashboard.php#add-user");
        exit;
    }

      $regex = '/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]{8,}$/';
    if($password && !preg_match($regex, $password)){
        $_SESSION['error_message1'] = "❌ كلمة المرور يجب أن تكون 8 أحرف على الأقل وتحتوي على أحرف وأرقام";
        header("Location: admin_dashboard.php#add-user");
        exit;
    }


    // تحقق من وجود المستخدم
    $check = $pdo->prepare("SELECT id FROM users WHERE username=?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        $_SESSION['error_message1'] = "❌ اسم المستخدم موجود مسبقاً";
        header("Location: admin_dashboard.php#add-user");
        exit;
    }

    // إضافة المستخدم
    $hashed = password_hash($password, PASSWORD_BCRYPT);
    $insert = $pdo->prepare("INSERT INTO users (username, password, is_admin, is_approved, created_at) VALUES (?, ?, ?, 0, NOW())");
    $insert->execute([$username, $hashed, $is_admin]);

    $_SESSION['success_message'] = "✅ تم إضافة المستخدم بنجاح";
    header("Location: admin_dashboard.php");
    exit;
}


// ====== موافقة المستخدم ======
if (isset($_GET['approve_id'])) {
    $approve_id = $_GET['approve_id'];

    // تحديث حالة الموافقة للمستخدم
    $approve = $pdo->prepare("UPDATE users SET is_approved = 1 WHERE id = ?");
    $approve->execute([$approve_id]);

    $_SESSION['success_message'] = "✅ تم الموافقة على المستخدم بنجاح";
    header("Location: admin_dashboard.php");
    exit;
}


// عرض المستخدم
$edit_user = null;

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_user = $stmt->fetch();
}




// ====== حذف مستخدم ======
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    
    // التحقق من أن المستخدم لا يحاول حذف نفسه
    if ($delete_id == $_SESSION['user_id']) {
        $_SESSION['error_message'] = "❌ لا يمكنك حذف حسابك الشخصي.";
        header("Location: admin_dashboard.php");
        exit;
    }

    $del = $pdo->prepare("DELETE FROM users WHERE id=?");
    $del->execute([$delete_id]);

    $_SESSION['success_message'] = "🗑️ تم حذف المستخدم";
    header("Location: admin_dashboard.php");
    exit;
}

$title = "Admin Dashboard";
include "head.php";
?>

<!DOCTYPE html>
<html lang="en">
    <?php 
    $title = "Admin_Dashboard";
    include "head.php";
    ?>
<body>

<?php include "nav.php"; ?>

<br> <br><br><br> <br><br>
<div class="admin-dashboard">
    <h2>Welcome, Admin</h2>

    <?php
    $last = $pdo->query("SELECT username, created_at FROM users ORDER BY created_at DESC LIMIT 1")->fetch();
    ?>

    <div class="last-added-card">
        <div class="card-icon">👤</div>
        <div class="card-info">
            <h4>Last Added User</h4>
            <p><strong><?= htmlspecialchars($last['username']); ?></strong></p>
            <span><?= date("Y-m-d H:i", strtotime($last['created_at'])) ?></span>
        </div>
    </div>


    <?php
    $last = $pdo->query("SELECT username, created_at FROM users ORDER BY created_at DESC LIMIT 1")->fetch();
    ?>

    <p style="background:#e6f3ff; padding:10px; border-radius:8px;">
        🔔 آخر إضافة: 
        <strong><?= htmlspecialchars($last['username']); ?></strong> —
        <span><?= date("Y-m-d H:i", strtotime($last['created_at'])) ?></span>
    </p>


    <?php if (isset($_SESSION['success_message'])): ?>
        <p style="color:green;"><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <p style="color:red;"><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></p>
    <?php endif; ?>

    <!-- قائمة المستخدمين -->
    <h3>Users List</h3>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Admin</th>
            <th>Date Added</th>
            <th>Actions</th>
            <th>Approve or Delete</th>
        </tr>

        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= $user['is_admin'] == 1 ? "Admin" : "User" ?></td>
            <td><?= $user['is_approved'] == 1 ? "Approved" : "Pending" ?></td>
            <td>
                    <?= date("Y-m-d H:i", strtotime($user['created_at'])) ?>
            </td>

            <td>
                <?php if ($user['is_approved'] == 0): ?>
                    <a href="admin_dashboard.php?approve_id=<?= $user['id'] ?>">Approve</a> |
                <?php endif; ?>
                <a href="admin_dashboard.php?delete_id=<?= $user['id'] ?>" onclick="return confirm('Delete user?');">
                    Delete
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- إضافة مستخدم -->
    <h3>Add New User</h3>
    <form method="POST" id="add-user">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>
                    
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm password" required>

        <label><input type="checkbox" name="is_admin"> Admin?</label>

         <?php if (isset($_SESSION['error_message1'])): ?>
        <p style="color:red;"><?= $_SESSION['error_message1']; unset($_SESSION['error_message1']); ?></p>
    <?php endif; ?>
     <?php if (isset($_SESSION['success_message1'])): ?>
        <p style="color:green;"><?= $_SESSION['success_message1']; unset($_SESSION['success_message1']); ?></p>
    <?php endif; ?>
        <button type="submit" name="add_user">Add User</button>
    </form>


</div>

<?php include "footer.php"; ?>
<script>
    const authBtn = document.getElementById("authBtn");
    authBtn.textContent = "Logout";
</script>
</body>
</html>