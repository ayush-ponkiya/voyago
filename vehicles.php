<?php
include("includes/config.php");

$search = "";

if (isset($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $result = mysqli_query(
        $conn,
        "SELECT * FROM vehicles
         WHERE vehicle_name LIKE '%$search%'
         OR vehicle_type LIKE '%$search%'"
    );

} else {

    $result = mysqli_query($conn, "SELECT * FROM vehicles");

}

/* Check query */
if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Available Vehicles - Voyago</title>

    <link rel="stylesheet" href="assets/css/vehicles.css">

</head>

<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar">

    <div class="logo">
    Voyago&nbsp;<span>Car</span>
</div>
    <div class="nav-links">

        <a href="index.php">Home</a>

        <a href="vehicles.php" class="active">
            Vehicles
        </a>
        <a href="register.php">Registration</a>

        <a href="login.php">
            Login
        </a>

        <a href="contact.php">
            Contact
        </a>

    </div>

</nav>


<!-- ================= SEARCH ================= -->

<div class="search-box">

    <form method="GET">

        <input
            type="text"
            name="search"
            value="<?php echo htmlspecialchars($search); ?>"
            placeholder="Search Vehicle"
        >

        <button type="submit">
            Search
        </button>

    </form>

</div>


<!-- ================= VEHICLES ================= -->

<div class="container">

    <h1 class="title">
        Available Vehicles
    </h1>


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

</div>


</body>
</html>