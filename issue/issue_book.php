<!-- <?php include("includes/header.php"); ?> -->


<?php
include("../config/db.php");

if(isset($_POST['issue_book'])){
    $user_id = $_POST['user_id'];
    $book_id = $_POST['book_id'];

    $issue_date = date("Y-m-d");
    $return_date = date("Y-m-d", strtotime("+7 days"));
    $issue_time = date("H:i:s");

    $query = "INSERT INTO issued_books 
    (user_id, book_id, issue_date, return_date, issue_time)
    VALUES 
    ('$user_id','$book_id','$issue_date','$return_date','$issue_time')";

    mysqli_query($conn, $query);

    echo "<script>alert('Book issued successfully');</script>";
}

// fetch users
$users = mysqli_query($conn, "SELECT id, name FROM users");

// fetch books
$books = mysqli_query($conn, "SELECT id, book_name FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Issue Book</h2>
    <form method="POST">

        <select name="user_id" required>
            <option value="">Select User</option>
            <?php while($u = mysqli_fetch_assoc($users)) { ?>
                <option value="<?php echo $u['id']; ?>">
                    <?php echo $u['name']; ?>
                </option>
            <?php } ?>
        </select>

        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while($b = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $b['id']; ?>">
                    <?php echo $b['book_name']; ?>
                </option>
            <?php } ?>
        </select>

        <button name="issue_book">Issue Book</button>
    </form>
</div>

</body>
</html>
