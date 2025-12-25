<?php
session_start();
include "conniction.php"; // تأكد أن اسم الملف صحيح

// تسجيل الخروج قبل أي HTML
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if(isset($_POST['login-nav'])) {
    session_destroy();
    
    header("Location: login.php");
    exit;
}

// التأكد من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

function clean($data){
    return htmlspecialchars(trim($data));
}


// معالجة طلبات AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        // إضافة مهمة
        $title = clean($_POST['title']);
        $description = clean($_POST['description']);
        $due_date = $_POST['due_date'];

        $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $title, $description, $due_date]);

        echo json_encode(["status" => "success"]);
        exit;
    }

    if (isset($_POST['edit'])) {
        // تعديل مهمة
        $id = (int) $_POST['id'];
        $title = clean($_POST['title']);
        $description = clean($_POST['description']);
        $due_date = $_POST['due_date'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ?, status = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$title, $description, $due_date, $status, $id, $user_id]);
        echo json_encode(["status" => "success"]);
        exit;
    }

    if (isset($_POST['delete'])) {
        // حذف مهمة
        $id = (int) $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
         echo json_encode(["status" => "success"]);
        exit;
    }

      // Mark as Done
    if (isset($_POST['mark_done'])) {
        $id = (int) $_POST['id'];
        $stmt = $pdo->prepare("UPDATE tasks SET status='done' WHERE id=? AND user_id=?");
        $stmt->execute([$id, $user_id]);

        echo json_encode(["status" => "success"]);
        exit;
    }
}



// جلب المهام
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY due_date ASC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="en">
    <?php
    $title = "user";
    include "head.php";
    ?>

   <style>
.navbar { width: 96%; }
</style>
<body>


<?php include "nav.php"?> 

<br><br><br><br> <br><br>

<div class="container">
<h2>Hello, <?= htmlspecialchars($_SESSION['username']) ?>! Your Advanced To-Do List</h2>

<div class="stats-container">
    <div class="stat-card">
        <h4>Total Tasks</h4>
        <p id="stat-total">0</p>
    </div>
    <div class="stat-card">
        <h4>Pending</h4>
        <p id="stat-pending">0</p>
    </div>
    <div class="stat-card">
        <h4>Done</h4>
        <p id="stat-done">0</p>
    </div>
    <div class="stat-card">
        <h4>Today</h4>
        <p id="stat-today">0</p>
    </div>
    <div class="stat-card">
        <h4>This Month</h4>
        <p id="stat-month">0</p>
    </div>
</div>

<!-- إضافة مهمة -->
<form method="POST" class="add-task">
    <input type="text" name="title" placeholder="Task Title" required>
    <textarea name="description" placeholder="Task Description"></textarea>
    <input type="date" name="due_date" id="due_date" required>
    <button name="add">Add Task</button>
</form>

    <!-- فلترة -->
  <select id="status_filter">
    <option value="all">All</option>
    <option value="pending">Pending</option>
    <option value="done">Done</option>
</select>
    
    <div class="filters">
    <input type="text" id="search_box" placeholder="Search..." onkeyup="filterTasks()">
    <input type="date" id="filter_date" onchange="filterTasks()">
    <select id="filter_month" onchange="filterTasks()">
        <option value="">All Months</option>
        <?php for ($m=1; $m<=12; $m++) echo "<option value='$m'>$m</option>"; ?>
    </select>
</div>

<hr>

<!-- عرض المهام -->
<?php foreach($tasks as $row): ?>
<div class="task-item <?= $row['status'] ?>"
     id="task-<?= $row['id'] ?>"
     data-due="<?= $row['due_date'] ?>"
     data-created="<?= $row['created_at'] ?>"
>
    <div class="task-header">
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <span class="status <?= $row['status'] ?>"><?= $row['status'] ?></span>
    </div>
    <div class="task-body"><?= nl2br(htmlspecialchars($row['description'])) ?></div>
    <div class="task-footer">Due: <?= $row['due_date'] ?> | Created: <?= $row['created_at'] ?></div>

        <!-- زر Done سريع -->
    <button class="done-btn" onclick="markDone(<?= $row['id'] ?>)">Mark as Done</button>

        <!-- زر عرض التفاصيل -->
    <button onclick="toggleDetails(<?= $row['id'] ?>)">Show Details</button>

    <!-- التفاصيل المخفية -->
        <div class="task-details" id="details-<?= $row['id'] ?>" style="display: none;">
    <form method="POST" onsubmit="saveTask(event, <?= $row['id'] ?>)">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
        <textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>
        <input type="date" name="due_date"  value="<?= $row['due_date'] ?>" required>
        <select name="status" id="status">
            <option value="pending" <?= $row['status']=='pending'?'selected':'' ?>>Pending</option>
            <option value="done" <?= $row['status']=='done'?'selected':'' ?>>Done</option>
        </select>

        <div class="task-actions">
            <button type="button" class="delete" onclick="deleteTask(<?= $row['id'] ?>)">Delete</button>
            <button class="edit">Save</button>
            </div>
    </form>
    </div>

   
</div>
<?php endforeach; ?>

<div class="logout">
    <form method="POST">
        <button name="logout">Logout</button>
    </form>
</div>
</div>


    <?php include "footer.php"; ?>

    <script src="js/user1.js"></script>
</body>
</html>
