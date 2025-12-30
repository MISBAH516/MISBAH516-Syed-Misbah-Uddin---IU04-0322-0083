<?php

$full_name = $_POST['full_name'];
$username  = $_POST['username'];
$email     = $_POST['email'];
$password  = $_POST['password'];
$contact   = $_POST['contact'];

$conn = mysqli_connect('localhost', 'root', '', 'SnapchatDB');

$query = "INSERT INTO snapchat_users(full_name, username, email, password, contact) 
          VALUES('$full_name', '$username', '$email', '$password', '$contact')";

mysqli_query($conn, $query);

echo "Signup Completed!";
?>
