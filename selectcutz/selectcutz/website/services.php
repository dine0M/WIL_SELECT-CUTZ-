<?php include 'db.php'; ?>
<!DOCTYPE html><html><head><title>Services</title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include 'header.php'; ?>
<main class="page"><h2 class="title">Our Haircut Services</h2><p style="text-align:center">Customers can browse this page without logging in.</p><div class="grid">
<?php $r=$conn->query("SELECT * FROM services WHERE AvailabilityStatus='Available'"); while($row=$r->fetch_assoc()): ?>
<div class="service"><img src="<?php echo e($row['ServiceImage']); ?>"><h3><?php echo e($row['ServiceName']); ?></h3><p><?php echo e($row['Description']); ?></p><p>Duration: <?php echo $row['Duration']; ?> minutes</p><div class="price">R<?php echo e($row['Price']); ?></div><br><a class="btn" href="book.php?service=<?php echo $row['ServiceID']; ?>">Book Appointment</a></div>
<?php endwhile; ?></div></main><?php include 'footer.php'; ?></body></html>
