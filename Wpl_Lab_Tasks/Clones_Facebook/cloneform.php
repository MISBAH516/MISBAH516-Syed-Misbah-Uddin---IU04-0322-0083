<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Facebook Signup Clone</title>
  <script src="../bootstrap/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>

<body style="background:#f0f2f5;">

  <div class="container">
    <h2 style="text-align:center; margin-top:25px; font-family:Arial; color:#1877f2;">
      Facebook – Create new account
    </h2>

    <form method="post" action="insert.php" style="background:white; padding:20px; border-radius:10px; margin-top:20px;">
      
      <div class="form-group" style="margin: 10px;">
        <label>First Name</label>
        <input type="text" class="form-control" name="first_name" id="first_name" placeholder="Enter first name">
        <small id="first_name_error" style="color:red;"></small>
      </div>

      <div class="form-group" style="margin: 10px;">
        <label>Last Name</label>
        <input type="text" class="form-control" name="last_name" id="last_name" placeholder="Enter last name">
        <small id="last_name_error" style="color:red;"></small>
      </div>

      <div class="form-group" style="margin: 10px;">
        <label>Email</label>
        <input type="text" class="form-control" name="email" id="email" placeholder="Enter email">
        <small id="email_error" style="color:red;"></small>
      </div>

      <div class="form-group" style="margin: 10px;">
        <label>Password</label>
        <input type="password" class="form-control" name="password" id="password" placeholder="Enter password">
        <small id="password_error" style="color:red;"></small>
      </div>

      <div class="form-group" style="margin: 10px;">
        <label>Contact</label>
        <input type="text" class="form-control" name="contact" id="contact" placeholder="Enter contact number">
        <small id="contact_error" style="color:red;"></small>
      </div>

      <button type="submit" class="btn btn-primary" style="margin: 10px; width:100%;" onclick="return validateForm();">
        Sign Up
      </button>

    </form>
  </div>

  <script>
    function validateForm() {
      var f = document.getElementById('first_name').value;
      var l = document.getElementById('last_name').value;
      var e = document.getElementById('email').value;
      var p = document.getElementById('password').value;
      var c = document.getElementById('contact').value;

      var nameRegex = /^[A-Za-z]+$/;
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      var contactRegex = /^[0-9]{11}$/;

      document.getElementById('first_name_error').innerHTML = "";
      document.getElementById('last_name_error').innerHTML = "";
      document.getElementById('email_error').innerHTML = "";
      document.getElementById('password_error').innerHTML = "";
      document.getElementById('contact_error').innerHTML = "";

      if (!nameRegex.test(f)) {
        document.getElementById('first_name_error').innerHTML = "Invalid first name";
        return false;
      }
      if (!nameRegex.test(l)) {
        document.getElementById('last_name_error').innerHTML = "Invalid last name";
        return false;
      }
      if (!emailRegex.test(e)) {
        document.getElementById('email_error').innerHTML = "Invalid email";
        return false;
      }
      if (p.length < 6) {
        document.getElementById('password_error').innerHTML = "Password must be 6+ characters";
        return false;
      }
      if (!contactRegex.test(c)) {
        document.getElementById('contact_error').innerHTML = "Contact must be 11 digits";
        return false;
      }

      return true;
    }
  </script>

</body>
</html>
