<!-- <?php include("includes/header.php"); ?> -->


<?php
include("../config/db.php");

if(isset($_POST['add_book'])){
    $serial_no = $_POST['serial_no'];
    $book_name = $_POST['book_name'];
    $subject = $_POST['subject'];
    $author = $_POST['author'];
    $publisher = $_POST['publisher'];
    $publish_year = $_POST['publish_year'];
    $language = $_POST['language'];
    $edition = $_POST['edition'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    $query = "INSERT INTO books 
    (serial_no, book_name, subject, author, publisher, publish_year, language, edition, quantity, category)
    VALUES 
    ('$serial_no','$book_name','$subject','$author','$publisher','$publish_year','$language','$edition','$quantity','$category')";

    mysqli_query($conn, $query);
    echo "<script>alert('Book added successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .form-box{
            margin-top: 100px;
            width: 400px;
            /* margin-left: auto;
            margin-right: auto; */
        }
    </style>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Add New Book</h2>
    <form method="POST">
        <input type="text" name="serial_no" placeholder="Serial No" required>
        <input type="text" name="book_name" placeholder="Book Name" required>
        <input type="text" name="subject" placeholder="Subject">
        <input type="text" name="author" placeholder="Author">
        <input type="text" name="publisher" placeholder="Publisher">
        <input type="number" name="publish_year" placeholder="Publish Year">
        <input type="text" name="language" placeholder="Language">
        <input type="text" name="edition" placeholder="Edition">
        <input type="number" name="quantity" placeholder="Quantity">
        <input type="text" name="category" placeholder="Category">

        <button name="add_book">Add Book</button>
    </form>
</div>

</body>
</html>
