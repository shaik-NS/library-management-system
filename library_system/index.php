<?php
include("php/db.php");

$sql="SELECT * FROM index_images LIMIT 1";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);

$image=$row['image'];
?>

<!DOCTYPE html>
<html>
<head>
<title>College Library</title>

<style>

/* BODY STYLE */
body{
margin:0;
padding:0;
font-family:Arial, Helvetica, sans-serif;
background-image:url('<?php echo $image; ?>');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;
}

/* HEADER */
.header{
background-color:teal;
color:white;
text-align:center;
padding:10px;
}

/* MARQUEE TEXT */
.header h2{
margin:0;
}

/* CENTER BOX */
.center-box{
position:absolute;
top:50%;
left:50%;
transform:translate(-50%,-50%);
text-align:center;
background:rgba(255,255,255,0.8);
padding:40px;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.3);
}

/* BUTTON STYLE */
.center-box a{
display:block;
width:200px;
margin:15px auto;
padding:12px;
text-decoration:none;
background-color:#007BFF;
color:white;
font-size:18px;
font-weight:bold;
border-radius:5px;
transition:0.3s;
}

/* HOVER EFFECT */
.center-box a:hover{
background-color:#0056b3;
}

</style>

</head>

<body>

<div class="header">
<marquee direction="left">
<h2>College Library Management System</h2>
</marquee>
</div>

<div class="center-box">

<a href="login.html">Login</a>

<a href="register.html">Register</a>

</div>

</body>
</html>