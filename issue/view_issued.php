<!-- <?php include("includes/header.php"); ?> -->


<?php
include("../config/db.php");

$query = "
SELECT issued_books.*, users.name AS user_name, books.book_name 
FROM issued_books
JOIN users ON issued_books.user_id = users.id
JOIN books ON issued_books.book_id = books.id
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issued Books</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .table-box {
            width: 90%;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        th {
            background: #4e73df;
            color: white;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="table-box">
    <h2>Issued Books</h2>

    <table>
        <tr>
            <th>Book_ID</th>
            <th>User</th>
            <th>Book</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Status</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['user_name']; ?></td>
            <td><?php echo $row['book_name']; ?></td>
            <td><?php echo $row['issue_date']; ?></td>
            <td><?php echo $row['return_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
