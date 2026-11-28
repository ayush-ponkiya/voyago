<?php
session_start();
include("includes/config.php");

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['full_name'];

            header("Location: user/dashboard.php");
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Email Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
    
<head>
    <title>Login - AyushDrive</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>
<div class="home-link">
    <a href="index.php">Home</a>
</div>
<h2 class="login-title">User Login</h2>
<div class="auth-box">
<?php
if ($message != "") {
    echo "<p style='color:red;'>$message</p>";
}
?>

<form method="POST">
<div class="form-group">

<label>Email</label><br>
<input type="email" name="email" required><br><br>
<div class="form-group">
<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button type="submit"  class="btn" name="login">Login</button>

</form>
<div class="auth-link">
<br>

<a href="register.php">Create New Account</a>

</body>
</html>