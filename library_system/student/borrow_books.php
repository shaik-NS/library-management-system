<?php
include("../php/db.php");

// Handle form submission
if(isset($_POST['borrow_books'])){
    $student_name = $_POST['student_name'];
    $book_name = $_POST['book_name'];
    $return_date = $_POST['return_date'];

    // Insert into borrow_table
    $insert_sql = "INSERT INTO borrow_books (student_name, book_name, return_date) 
                   VALUES ('$student_name', '$book_name', '$return_date')";
                   
    if(mysqli_query($conn, $insert_sql)){
        $success = "Book reserved successfully!";
    } else {
        $error = "Error reserving book.";
    }
}

// Fetch all books
$sql = "SELECT title FROM books";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Borrow Book</title>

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
width:420px;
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

/* LABEL */
.center-box label{
display:block;
margin-top:10px;
font-weight:bold;
}

/* INPUT FIELDS */
.center-box input,
.center-box select{
width:100%;
padding:10px;
margin-top:5px;
border:1px solid #ccc;
border-radius:5px;
}

/* BUTTON */
.center-box button{
width:100%;
padding:10px;
margin-top:20px;
background:#007BFF;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

.center-box button:hover{
background:#0056b3;
}

/* LINK BUTTON */
.link-btn{
display:block;
text-align:center;
margin-top:15px;
text-decoration:none;
background:#28a745;
color:white;
padding:10px;
border-radius:5px;
}

.link-btn:hover{
background:#1e7e34;
}

.success{
color:green;
text-align:center;
}

.error{
color:red;
text-align:center;
}

</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
<marquee class="marquee">College Library Management System</marquee>
</div>

<!-- CENTER BOX -->
<div class="center-box">

<h2>Borrow Book</h2>

<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<label>Your Name:</label>
<input type="text" name="student_name" required>

<label>Select Book:</label>
<select name="book_name" required>

<option value="">--Select--</option>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<option value="<?= $row['title'] ?>">
<?= $row['title'] ?>
</option>

<?php endwhile; ?>

</select>

<label>Return Date:</label>
<input type="date" name="return_date" required>

<button type="submit" name="borrow_books">Reserve Book</button>

</form>

<a href="mybook.php" class="link-btn">My Reserved Books</a>

</div>

</body>
</html>