<?php

session_start();
include "config.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");

}else{

    echo "<script>
        alert('Wrong Username or Password');
        window.location='index.php';
    </script>";

}

?>