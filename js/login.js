

document.getElementById("login-form").addEventListener("submit", function (e) {
  e.preventDefault();

  let formData = new FormData(this);

  fetch("", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((data) => {
      let alertBox = document.getElementById("alert-box");

      if (data.status === "error") {
        alertBox.className = "alert-error";
        alertBox.textContent = data.message;
        alertBox.style.display = "block";
      } else if (data.status === "success") {
        alertBox.className = "alert-success";
        alertBox.textContent = data.message;
        alertBox.style.display = "block";

        setTimeout(() => {
          window.location.href = data.redirect_url;
        }, 1200);
      }

      // إخفاء الرسالة بعد 3 ثوانٍ
      setTimeout(() => {
        alertBox.style.display = "none";
      }, 3000);
    });
});



document.getElementById("login-form").addEventListener("submit", function (event) {
    event.preventDefault(); // منع إرسال النموذج بالطريقة التقليدية

   

    // إرسال طلب AJAX إلى PHP للتحقق من المدخلات
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "login.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    // عند استلام الرد من PHP
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        try {
          var response = JSON.parse(xhr.responseText);

          // إذا كانت الاستجابة ناجحة
          if (response.status === "success") {
            window.location.href = response.redirect_url; // إعادة التوجيه إلى الصفحة المناسبة
          } else {
            // عرض رسالة الخطأ في حال عدم صحة المدخلات
            errorMessage.textContent = response.message;
          }
        } catch (e) {
          // إذا حدث خطأ في تحليل JSON
          errorMessage.textContent = "حدث خطأ في الاتصال بالخادم";
        }
      }
    };

   
  });
