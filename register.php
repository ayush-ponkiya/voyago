<?php
include("includes/config.php");

$message = "";

if (isset($_POST['register'])) {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, phone, password)
            VALUES ('$full_name', '$email', '$phone', '$password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Registration Successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - AyushDrive</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<h2 class="login-titles">User Registration</h2>
<div class="auth-box">

<?php
if ($message != "") {
    echo "<p style='color:green;'>$message</p>";
}
?>

<form method="POST">
<div class="form-group">
    <label>Full Name</label><br>
    <input type="text" name="full_name" required><br><br>
<div class="form-group">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
<div class="form-group">
    <label>Phone</label><br>
    <input type="text" name="phone" required><br><br>
<div class="form-group">
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" class="btn" name="register">Register</button>

</form>
<div class="auth-link">
<br>

<a href="login.php">Already have an account? Login</a>

</body>
</html>