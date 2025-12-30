<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Snapchat Signup Clone</title>
  <!-- <script src="../bootstrap/js/bootstrap.min.js"></script> -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css"> -->
</head>

<body style="background:#fff7e6;">

  <div class="container">
    <h2 style="text-align:center; margin-top:25px; font-family:Arial; color:#fffc00;">
      Snapchat – Sign up
    </h2>

    <form method="post" action="snapinsert.php" style="background:white; padding:20px; border-radius:10px; margin-top:20px;">
      
      <div class="form-group" style="margin: 10px;">
        <label>Full Name</label>
        <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Enter full name">
        <small id="full_name_error" style="color:red;"></small>
      </div>

      <div class="form-group" style="margin: 10px;">
        <label>Username</label>
        <input type="text" class="form-control" name="username" id="username" placeholder="Enter username">
        <small id="username_error" style="color:red;"></small>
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
      var full_name = document.getElementById('full_name').value;
      var username = document.getElementById('username').value;
      var email = document.getElementById('email').value;
      var password = document.getElementById('password').value;
      var contact = document.getElementById('contact').value;

      var nameRegex = /^[A-Za-z ]+$/;
      var usernameRegex = /^[A-Za-z0-9_]+$/;
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      var contactRegex = /^[0-9]{11}$/;

      document.getElementById('full_name_error').innerHTML = "";
      document.getElementById('username_error').innerHTML = "";
      document.getElementById('email_error').innerHTML = "";
      document.getElementById('password_error').innerHTML = "";
      document.getElementById('contact_error').innerHTML = "";

      if (!nameRegex.test(full_name)) {
        document.getElementById('full_name_error').innerHTML = "Invalid full name";
        return false;
      }
      if (!usernameRegex.test(username)) {
        document.getElementById('username_error').innerHTML = "Invalid username";
        return false;
      }
      if (!emailRegex.test(email)) {
        document.getElementById('email_error').innerHTML = "Invalid email";
        return false;
      }
      if (password.length < 6) {
        document.getElementById('password_error').innerHTML = "Password must be 6+ characters";
        return false;
      }
      if (!contactRegex.test(contact)) {
        document.getElementById('contact_error').innerHTML = "Contact must be 11 digits";
        return false;
      }

      return true;
    }
  </script>

</body>
</html>
