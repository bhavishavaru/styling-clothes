<?php
session_start();

// ✅ Ensure this path is correct relative to this file
include_once('includes/config.php');
extract($_POST);
$qry="select * from users where username='$username' && password='".md5($password)."'";
$result = mysqli_query($conn,$qry)or exit("select user fail".mysqli_error($conn));
$count=mysqli_num_rows($result);
if($count>0){
    $_SESSION['uname']=$username;
    header("location:homepage.php");
}else{
    $_SESSION["erro"]="username or password is incorrect";
    header("location:index.php");
}
?>
