

<?php
include("config/db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = $_POST['password'];

    $query = "INSERT INTO users (name, email, contact, password)
              VALUES ('$name','$email','$contact','$password')";
    
    mysqli_query($conn, $query);
    echo "<script>alert('User registered successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">
    <h2>User Registration</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="contact" placeholder="Contact" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="register">Register</button>
    </form>
</div>

</body>
</html>
