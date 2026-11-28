<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "admin" && $password == "admin123") {

        $_SESSION['admin'] = $username;

        header("Location: dashboard.php");
        exit();

    } else {
        $message = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Login</title>

    <link rel="stylesheet" href="../assets/css/admin-auth.css">

</head>

<body>

<div class="admin-container">

    <div class="admin-box">

        <h2>Admin Login</h2>

        <?php if ($message != "") { ?>
            <div class="error-message">
                <?php echo $message; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="form-group">
                <input
                    type="text"
                    name="username"
                    placeholder="Username"
                    required
                >
            </div>

            <div class="form-group">
                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Password"
                    required
                >
                 <span class="toggle-password" onclick="togglePassword()">👁</span>
            </div>

            <button type="submit" name="login" class="btn">
                Login
            </button>

        </form>

        <div class="footer-text">
            © 2026 Voyago | Admin Panel
        </div>

    </div>

</div>
<script>
function togglePassword() {

    const password = document.getElementById("password");

    if (password.type === "password") {
        password.type = "text";
    } else {
        password.type = "password";
    }
}
</script>
</body>
</html>