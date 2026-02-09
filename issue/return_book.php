<!-- <?php include("includes/header.php"); ?> -->


<?php
include("../config/db.php");

if(isset($_POST['return_book'])){
    $issue_id = $_POST['issue_id'];

    // get issue record
    $query = "SELECT * FROM issued_books WHERE id='$issue_id'";
    $result = mysqli_query($conn, $query);
    $issue = mysqli_fetch_assoc($result);

    $today = date("Y-m-d");
    $return_date = $issue['return_date'];

    $fine = 0;

    if($today > $return_date){
        $days_late = (strtotime($today) - strtotime($return_date)) / (60*60*24);
        $fine = $days_late * 5; // ₹5 per day fine
    }

    // update issue status
    mysqli_query($conn, "UPDATE issued_books SET status='returned' WHERE id='$issue_id'");

    // insert fine if needed
    if($fine > 0){
        $user_id = $issue['user_id'];
        $book_id = $issue['book_id'];

        mysqli_query($conn, "INSERT INTO fines (user_id, book_id, fine_amount, remark)
        VALUES ('$user_id','$book_id','$fine','Late return')");
    }

    echo "<script>alert('Book returned. Fine: ₹$fine');</script>";
}

// fetch issued books
$issues = mysqli_query($conn, "
SELECT issued_books.id, users.name, books.book_name
FROM issued_books
JOIN users ON issued_books.user_id = users.id
JOIN books ON issued_books.book_id = books.id
WHERE issued_books.status='issued'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Return Book</h2>
    <form method="POST">

        <select name="issue_id" required>
            <option value="">Select Issued Book</option>
            <?php while($i = mysqli_fetch_assoc($issues)) { ?>
                <option value="<?php echo $i['id']; ?>">
                    <?php echo $i['name'] . " - " . $i['book_name']; ?>
                </option>
            <?php } ?>
        </select>

        <button name="return_book">Return Book</button>
    </form>
</div>

</body>
</html>
