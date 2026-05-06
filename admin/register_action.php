<?php
include "Database.php";

if(isset($_POST['admin_register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $cpassword = mysqli_real_escape_string($conn, $_POST['cpassword']);

    if($name == "" || $email == "" || $password == "" || $cpassword == ""){
        echo json_encode(["status"=>303,"message"=>"All fields required"]);
        exit();
    }

    if($password != $cpassword){
        echo json_encode(["status"=>303,"message"=>"Passwords do not match"]);
        exit();
    }

    $check = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo json_encode(["status"=>303,"message"=>"Email already exists"]);
        exit();
    }

    $insert = mysqli_query($conn,
        "INSERT INTO admin (name,email,password,is_active) 
         VALUES ('$name','$email','$password','1')"
    );

    if($insert){
        echo json_encode(["status"=>202,"message"=>"Registered Successfully"]);
    } else {
        echo json_encode(["status"=>303,"message"=>"Database Error"]);
    }
}
?>
