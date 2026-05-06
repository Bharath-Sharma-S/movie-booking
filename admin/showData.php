<?php
include "Database.php";
session_start();

// check empty
if($_POST['email'] == '' || $_POST['password'] == ''){
    echo 0;
    exit();
}

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// correct query
$sql_query = "SELECT * FROM admin 
              WHERE email='$email' 
              AND password='$password' 
              AND is_active='1'";

$result = mysqli_query($conn, $sql_query);

if(mysqli_num_rows($result) > 0){
    $_SESSION['admin'] = $email;
    echo 1;   // ✅ success
} else {
    echo 0;   // ❌ fail
}
?>
