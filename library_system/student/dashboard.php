<?php
session_start();

if(!isset($_SESSION['student']))
{
header("Location:../login.html");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Dashboard</title>

<style>

/* BODY */
body{
margin:0;
padding:0;
font-family:Arial, Helvetica, sans-serif;
background:#f2f2f2;
}

/* HEADER */
.header{
background-color:teal;
color:white;
text-align:center;
padding:15px;
font-size:22px;
font-weight:bold;
}

/* DASHBOARD BOX */
.dashboard-box{
width:400px;
background:white;
padding:30px;
margin:120px auto;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.2);
text-align:center;
}

/* LINKS AS BUTTONS */
.dashboard-box a{
display:block;
width:220px;
margin:15px auto;
padding:12px;
text-decoration:none;
background:#007BFF;
color:white;
font-size:16px;
border-radius:5px;
transition:0.3s;
}

/* HOVER */
.dashboard-box a:hover{
background:#0056b3;
}

</style>

</head>

<body>

<div class="header">
<marquee>College Library Management System</marquee>
</div>

<div class="dashboard-box">

<h2>Student Dashboard</h2>

<a href="books.php">View Books</a>

<a href="borrow_books.php">My Books</a>

<a href="mybook.php">Reserved Books</a>



</div>

</body>
</html>