<?php
include("../php/db.php");

$sql="SELECT * FROM books";
$result=mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Books</title>

<style>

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

/* BOOK CONTAINER */
.book-box{
width:600px;
margin:80px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.2);
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#007BFF;
color:white;
}

tr:nth-child(even){
background:#f9f9f9;
}

/* BACK BUTTON */
.back-btn{
display:block;
width:150px;
margin:20px auto;
padding:10px;
text-align:center;
background:#007BFF;
color:white;
text-decoration:none;
border-radius:5px;
}

.back-btn:hover{
background:#0056b3;
}

</style>

</head>

<body>

<div class="header">
<marquee>College Library Management System</marquee>
</div>

<div class="book-box">

<h2 align="center">Available Books</h2>

<table>

<tr>
<th>Book Title</th>
<th>Author</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['author']; ?></td>
</tr>

<?php
}
?>

</table>

<a href="dashboard.php" class="back-btn">Back</a>

</div>

</body>
</html>