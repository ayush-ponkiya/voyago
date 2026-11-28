<?php
include("includes/config.php");

$result = mysqli_query($conn, "SELECT * FROM vehicles ORDER BY id DESC LIMIT 6");

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Voyago - Home</title>

    <link rel="stylesheet" href="assets/css/index.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <div class="logo">
    Voyago&nbsp;<span>Car</span>
</div>

    <div class="nav-links">
        <a href="index.php" class="active">Home</a>
        <a href="vehicles.php">Vehicles</a>
        <a href="register.php">Registration</a>
        <a href="login.php">Login</a>
        <a href="contact.php">Contact</a>
    </div>

</nav>


<!-- HERO -->
<section class="hero">

    <h1>Welcome to Voyago</h1>

    <p>Your Trusted Online Vehicle Booking Platform</p>

    <a href="vehicles.php" class="book-btn">
        Book Vehicle
    </a>

</section>


<!-- DYNAMIC VEHICLES -->
<section class="vehicles-section">

    <h2>Available Vehicles</h2>

    <div class="vehicle-grid">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <div class="vehicle-card">

            <img
                src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                alt="Vehicle Image"
            >

            <div class="vehicle-info">

                <h3>
                    <?php echo htmlspecialchars($row['vehicle_name']); ?>
                </h3>

                <p>
                    <b>Type:</b>
                    <?php echo htmlspecialchars($row['vehicle_type']); ?>
                </p>

                <div class="price">
                    ₹<?php echo htmlspecialchars($row['price_per_day']); ?>/Day
                </div>

                <a
                    href="booking.php?id=<?php echo $row['id']; ?>"
                    class="btn-book"
                >
                    Book Now
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

    <a href="vehicles.php" class="view-btn">
        View All Vehicles
    </a>

</section>


<footer>
    <p>© 2026 Voyago. All Rights Reserved.</p>
</footer>

</body>
</html>