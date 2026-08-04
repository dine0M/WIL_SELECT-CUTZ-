<?php include 'db.php'; ?>
<!DOCTYPE html><html><head><title>SELECT CUTZ</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php include 'header.php'; ?>
<section class="hero">
  <div><h1>Look Good.<br><span class="gold">Feel Confident.</span></h1><p>Customers can browse services without logging in. To book an appointment, customers must register or log in first.</p><a class="btn" href="book.php">Book Appointment</a><a class="btn outline" href="services.php">Browse Services</a></div>
 
</section>

<section class="page"><h2 class="title">Featured Services</h2><div class="grid">
<?php $r=$conn->query("SELECT * FROM services LIMIT 3"); while($row=$r->fetch_assoc()): ?>
<div class="service"><img src="<?php echo e($row['ServiceImage']); ?>"><h3><?php echo e($row['ServiceName']); ?></h3><p><?php echo e($row['Description']); ?></p><div class="price">R<?php echo e($row['Price']); ?></div><br><a class="btn" href="book.php?service=<?php echo $row['ServiceID']; ?>">Book Now</a></div>
<?php endwhile; ?></div></section>
<?php include 'footer.php'; ?></body></html>
