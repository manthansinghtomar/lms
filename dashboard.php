<?php include("includes/header.php"); ?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
include("config/db.php");
?>




<?php
include("config/db.php");

// total books
$book_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$book_data = mysqli_fetch_assoc($book_query);

// total users
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$user_data = mysqli_fetch_assoc($user_query);

// issued books
$issue_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM issued_books");
$issue_data = mysqli_fetch_assoc($issue_query);

// unpaid fines
$fine_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM fines WHERE fine_status='unpaid'");
$fine_data = mysqli_fetch_assoc($fine_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            margin: 0;
        }

        .header {
            background: #4e73df;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 24px;
        }

        .container {
            display: flex;
            justify-content: space-around;
            margin-top: 40px;
        }

        .card {
            background: white;
            width: 200px;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .card h2 {
            margin: 10px 0;
            color: #4e73df;
        }

        .links {
            text-align: center;
            margin-top: 40px;
            color: #4e73df; 
        }

        .links a {
            margin: 10px;
            padding: 10px 15px;
            background: #1cc88a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<!-- <div class="header">
    Library Dashboard |
    Welcome 
    | <a href="logout.php" style="color:white;">Logout</a>
</div> -->



<div class="container">
    <div class="card">
        <h3>Total Books</h3>
        <h2><?php echo $book_data['total']; ?></h2>
    </div>

    <div class="card">
        <h3>Total Users</h3>
        <h2><?php echo $user_data['total']; ?></h2>
    </div>

    <div class="card">
        <h3>Issued Books</h3>
        <h2><?php echo $issue_data['total']; ?></h2>
    </div>

    <div class="card">
        <h3>Pending Fines</h3>
        <h2><?php echo $fine_data['total']; ?></h2>
    </div>
</div>

<div class="links">
    <a href="books/add_book.php">Add Book</a>
    <a href="books/view_books.php">View Books</a>
    <a href="issue/issue_book.php">Issue Book</a>
    <a href="issue/view_issued.php">Issued Books</a>
    <a href="issue/return_book.php">Return Book</a>
</div>




</body>
</html>
