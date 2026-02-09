<!-- <?php include("includes/header.php"); ?> -->


<?php
include("../config/db.php");

$query = "SELECT * FROM books";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Books</title>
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
    <h2>All Books</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Serial No</th>
            <th>Book Name</th>
            <th>Subject</th>
            <th>Author</th>
            <th>publisher</th>
            <th>Quantity</th>
            <th>cost</th>
            <th>Category</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['serial_no']; ?></td>
            <td><?php echo $row['book_name']; ?></td>
            <td><?php echo $row['subject']; ?></td>
            <td><?php echo $row['author']; ?></td>
            <td><?php echo $row['publisher']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['cost']; ?></td>
            <td><?php echo $row['category']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
