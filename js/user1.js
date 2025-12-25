/* ==========================
   🔧 دوال مساعدة
========================== */

console.log("user.js loaded successfully!");

function qs(sel, ctx = document) {
  return ctx.querySelector(sel);
}
function qsa(sel, ctx = document) {
  return Array.from(ctx.querySelectorAll(sel));
}

// AJAX POST
function ajaxPost(fd) {
  return fetch("user.php", { method: "POST", body: fd }).then((r) => r.json());
}

/* ==========================
   📊 تحديث الإحصائيات
========================== */
function updateStats() {
  const tasks = qsa(".task-item");

  const total = tasks.length;
  const pending = tasks.filter((t) => t.classList.contains("pending")).length;
  const done = tasks.filter((t) => t.classList.contains("done")).length;

  const today = tasks.filter((task) => {
    const due = new Date(task.dataset.due);
    const now = new Date();
    return due.toDateString() === now.toDateString();
  }).length;

  const month = tasks.filter((task) => {
    const due = new Date(task.dataset.due);
    const now = new Date();
    return (
      due.getMonth() === now.getMonth() &&
      due.getFullYear() === now.getFullYear()
    );
  }).length;

  qs("#stat-total").textContent = total;
  qs("#stat-pending").textContent = pending;
  qs("#stat-done").textContent = done;
  qs("#stat-today").textContent = today;
  qs("#stat-month").textContent = month;
}

/* ==========================
   🔍 الفلاتر
========================== */
function filterTasks() {
  const q = (qs("#search_box")?.value || "").toLowerCase();
  const date = qs("#filter_date")?.value || "";
  const month = qs("#filter_month")?.value || "";
  const statusFilter = qs("#status_filter")?.value || "all";

  qsa(".task-item").forEach((item) => {
    const text = item.textContent.toLowerCase();
    const due = item.dataset.due || "";
    const status = item.classList.contains("done") ? "done" : "pending";

    let show = true;

    if (q && !text.includes(q)) show = false;
    if (date && due !== date) show = false;

    if (month) {
      const itemMonth = new Date(due).getMonth() + 1;
      if (String(itemMonth) !== String(month)) show = false;
    }

    if (statusFilter !== "all" && statusFilter !== status) show = false;

    item.style.display = show ? "block" : "none";
  });

  updateStats();
}

// ربط الفلاتر
["search_box", "filter_date", "filter_month"].forEach((id) => {
  const el = document.getElementById(id);
  if (el)
    el.addEventListener(id === "search_box" ? "keyup" : "change", filterTasks);
});

document.addEventListener("change", (e) => {
  if (e.target.id === "status_filter") filterTasks();
});

/* ==========================
   📂 فتح التفاصيل
========================== */
function toggleDetails(id) {
  const details = qs("#details-" + id);
  if (!details) return;

  if (details.style.display === "block") {
    details.style.display = "none";
  } else {
    details.style.display = "block";
  }
}

/* ==========================
   ☑️ Mark as Done
========================== */
function markDone(id) {
  const fd = new FormData();
  fd.append("mark_done", "true");
  fd.append("id", id);

  ajaxPost(fd).then((res) => {
    if (res.status === "success") {
      const item = qs("#task-" + id);
      if (!item) return;

      item.classList.remove("pending");
      item.classList.add("done");

      const st = item.querySelector(".status");
      st.textContent = "done";
      st.className = "status done";

      updateStats();
    }
  });
}

/* ==========================
   ➕ إضافة مهمة
========================== */
const addForm = qs(".add-task");
if (addForm) {
  addForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const fd = new FormData(addForm);
    fd.append("add", 1);

    ajaxPost(fd).then((res) => {
      if (res.status === "success") location.reload();
      else alert("خطأ في إضافة المهمة");
    });
  });
}

/* ==========================
   ✏️ تعديل مهمة
========================== */
function saveTask(e, id) {
  e.preventDefault();
  const fd = new FormData(e.target);
  fd.append("edit", 1);
  if (!fd.get("id")) fd.append("id", id);

  ajaxPost(fd).then((res) => {
    if (res.status === "success") location.reload();
    else alert("فشل التعديل");
  });
}

/* ==========================
   🗑️ حذف مهمة
========================== */
function deleteTask(id) {
  if (!confirm("هل تريد الحذف؟")) return;

  const fd = new FormData();
  fd.append("delete", 1);
  fd.append("id", id);

  ajaxPost(fd).then((res) => {
    if (res.status === "success") {
      const item = qs("#task-" + id);
      if (item) item.remove();
      updateStats();
    }
  });
}

/* ==========================
   🔔 تنبيه المهام القريبة
========================== */
function requestNotificationPermission() {
  if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
  }
}
requestNotificationPermission();

function checkDueDates() {
  const now = new Date();
  const oneDay = 86400000;

  qsa(".task-item").forEach((item) => {
    const dueStr = item.dataset.due;
    if (!dueStr) return;

    const due = new Date(dueStr);
    const diff = due - now;

    if (diff > 0 && diff <= oneDay) {
      item.style.background = "#fff1f2"; // خفيف
      if (Notification.permission === "granted" && !item.dataset.notified) {
        new Notification("⏰ تذكير بمهمة قريبة!", {
          body: item.querySelector("h3").innerText,
        });
        item.dataset.notified = "1";
      }
    } else {
      item.style.background = "";
    }
  });
}

setInterval(checkDueDates, 60000);
checkDueDates();

// تشغيل الفلاتر بعد التحميل
window.onload = () => {
  filterTasks();
  updateStats();
};


//  تبديل زر تسجيل الدخول/الخروج بناءً على حالة المستخدم

const authBtn = document.getElementById("authBtn");
authBtn.textContent = "Logout";

