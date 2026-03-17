<?php

session_start();
include("db.php");

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);

if($row['role']=="admin")
{
$_SESSION['admin']=$row['id'];
header("Location:../admin/dashboard.php");
}
else
{
$_SESSION['student']=$row['id'];
header("Location:../student/dashboard.php");
}

?>