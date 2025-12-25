

document.getElementById("signup-form").addEventListener("submit", function (e) {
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

      setTimeout(() => {
        alertBox.style.display = "none";
      }, 3000);
    });
});




// Function to validate the password
function validatePassword(password) {
  var regex = /^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z\d]{8,}$/;
  return regex.test(password);
}

// Function to validate the form
function validateForm() {
  var username = document.getElementsByName("username")[0].value;
  var password = document.getElementsByName("password")[0].value;
  var confirmPassword = document.getElementsByName("confirm_password")[0].value;
  var errorMessage = document.getElementById("error-message");

  errorMessage.textContent = "";

  if (username === "" || password === "" || confirmPassword === "") {
    errorMessage.textContent = "All fields are required.";
    return false;
  }

  if (username.length < 4) {
    errorMessage.textContent = "Username must be at least 4 characters long.";
    return false;
  }

  if (!validatePassword(password)) {
    errorMessage.textContent =
      "Password must contain at least one letter and one number, and be at least 8 characters long.";
    return false;
  }

  if (password !== confirmPassword) {
    errorMessage.textContent = "Passwords do not match.";
    return false;
  }

  return true;
}

// SEND USING AJAX
document
  .getElementById("signup-form")
  .addEventListener("submit", function (event) {
    event.preventDefault();

    if (!validateForm()) {
      return; // stop if validation fails
    }

    var formData = new FormData(this);
    var errorMessage = document.getElementById("error-message");
    errorMessage.textContent = "";

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "register_api.php", true);

    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4 && xhr.status === 200) {
        try {
          var response = JSON.parse(xhr.responseText);

          if (response.status === "success") {
            window.location.href = response.redirect_url;
          } else {
            errorMessage.textContent = response.message;
          }
        } catch (e) {
          errorMessage.textContent = "خطأ في الاتصال بالخادم";
        }
      }
    };

    xhr.send(formData);
  });
