<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div style="background:#4e73df; padding:15px; color:white;">
    <span style="font-size:20px;">
        LMS | Welcome <?php echo $_SESSION['user']['name']; ?>
    </span>

    <span style="float:right;">
        <a href="/lms/dashboard.php" style="color:white; margin:10px; text-decoration: none;">Dashboard</a>
        <a href="/lms/books/add_book.php" style="color:white; margin:10px; text-decoration: none;">Add Book</a>
        <a href="/lms/books/view_books.php" style="color:white; margin:10px; text-decoration: none;">View Books</a>
        <a href="/lms/issue/issue_book.php" style="color:white; margin:10px; text-decoration: none;">Issue</a>
        <a href="/lms/issue/view_issued.php" style="color:white; margin:10px; text-decoration: none;">Issued</a>
        <a href="/lms/issue/return_book.php" style="color:white; margin:10px; text-decoration: none;">Return</a>
        <a href="/lms/logout.php" style="color:white; margin:10px;">Logout</a>
    </span>
</div>
