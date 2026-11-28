<img src="car1.jpg<?php echo $row['image']; ?>" width="250">

<h3><?php echo $row['vehicle_name']; ?></h3>

<p>₹<?php echo $row['price_per_day']; ?></p>

<a href="booking.php?id=<?php echo $row['id']; ?>">
Book Now
</a>