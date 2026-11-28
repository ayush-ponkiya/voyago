<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AyushDrive - Contact</title>

    <link rel="stylesheet" href="assets/css/contact.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo">
    AyushDrive&nbsp;<span>Car</span>
</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="vehicles.php">Vehicles</a>
        <a href="register.php">Registration</a>
        <a href="login.php">Login</a>
        <a href="contact.php" class="active">Contact</a>
    </div>

</nav>


<!-- CONTACT SECTION -->
<div class="contact-container">

    <div class="contact-box">

        <h1>Contact Us</h1>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Your Message</label>
            <textarea name="message" placeholder="Enter your message" required></textarea>

            <button type="submit">
                Send Message
            </button>

        </form>

        <div class="contact-info">

            <p>📍 Rajkot, Gujarat</p>

            <p>📞 +91 9876543210</p>

            <p>✉️ ayushdrive@gmail.com</p>

        </div>

    </div>

</div>

</body>
</html>