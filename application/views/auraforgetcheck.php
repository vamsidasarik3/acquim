<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AuraVoice Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="col-md-6 offset-md-3 p-4 bg-white shadow rounded">
      <h4 class="text-center mb-4 text-primary">Login to AuraVoice</h4>

      <div class="mb-3">
        <label for="mobile" class="form-label">Mobile Number</label>
        <input type="text" class="form-control" id="mobile" placeholder="Enter your mobile number">
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" placeholder="Enter your password">
      </div>

      <div class="text-center">
        <button id="loginBtn" class="btn btn-primary w-100">Login</button>
      </div>

      <div id="message" class="mt-3 text-center"></div>
    </div>
  </div>

  <script>
    document.getElementById('loginBtn').addEventListener('click', function() {
      const mobile = document.getElementById('mobile').value.trim();
      const password = document.getElementById('password').value.trim();
      const messageBox = document.getElementById('message');

      // Validation
      if (mobile === "" || password === "") {
        messageBox.innerHTML = `<div class="text-danger">Please enter both mobile number and password.</div>`;
        return;
      }

      messageBox.innerHTML = `<div class="text-info">Logging in, please wait...</div>`;

      // 🔹 API CALL
      fetch("https://gsimr.co.in/kasho/api/ApiCommonController/aura_login", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          mobile_no: mobile,
          password: password
        })
      })
      .then(response => {
        if (!response.ok) throw new Error("Network response was not ok");
        return response.json();
      })
      .then(data => {
        console.log(data);

        if (data.status === true) {
          // ✅ Login Success
          messageBox.innerHTML = `<div class="text-success">${data.message}</div>`;
          
          // Example redirect after 2 seconds
          setTimeout(() => {
            window.location.href = "dashboard.html"; // Change to your dashboard page
          }, 2000);

        } else {
          // ❌ Login Failed
          messageBox.innerHTML = `<div class="text-danger">${data.message}</div>`;
        }
      })
      .catch(error => {
        console.error("Fetch Error:", error);
        messageBox.innerHTML = `<div class="text-danger">Network error occurred. Please try again.</div>`;
      });
    });
  </script>

</body>
</html>
