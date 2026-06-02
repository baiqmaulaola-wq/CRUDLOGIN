<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "12345"){

    $_SESSION['username'] = $username;

    header("Location: dashboard.php");

}else{

    header("Location: login.php?error=true");

}
?>