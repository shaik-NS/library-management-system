<?php
include("../php/db.php");

// Fetch all reserved books
$sql = "SELECT student_name, book_name, return_date FROM borrow_books ORDER BY return_date ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Reserved Books</title>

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

/* CENTER BOX */
.center-box{
width:600px;
background:white;
padding:30px;
margin:100px auto;
border-radius:10px;
box-shadow:0px 0px 10px rgba(0,0,0,0.2);
}

/* TITLE */
.center-box h2{
text-align:center;
margin-bottom:20px;
}

/* TABLE */
table{
width:100%;
border-collapse:collapse;
}

th, td{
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

/* BUTTON LINK */
.link-btn{
display:block;
width:200px;
margin:20px auto;
padding:10px;
text-align:center;
background:#28a745;
color:white;
text-decoration:none;
border-radius:5px;
}

.link-btn:hover{
background:#1e7e34;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
<marquee>College Library Management System</marquee>
</div>

<!-- CENTER BOX -->
<div class="center-box">

<h2>Reserved Books</h2>

<table>
<tr>
<th>Student Name</th>
<th>Book Name</th>
<th>Return Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>
<td><?= $row['student_name'] ?></td>
<td><?= $row['book_name'] ?></td>
<td><?= $row['return_date'] ?></td>
</tr>

<?php endwhile; ?>

</table>

<a href="borrow_books.php" class="link-btn">Borrow More Books</a>

</div>

</body>
</html>