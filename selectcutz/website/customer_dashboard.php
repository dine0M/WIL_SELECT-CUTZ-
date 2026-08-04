<?php
session_start(); include 'db.php'; 
if(!isset($_SESSION['customer_id'])){header('Location: login.php');exit;} 
$cid=intval($_SESSION['customer_id']); $notice='';
if(isset($_GET['booked'])){$notice='<div class="alert">Booking saved successfully and it is now visible on your dashboard.</div>';}
if(isset($_GET['cancel'])){
    $id=intval($_GET['cancel']);
    $s=$conn->prepare("UPDATE bookings SET BookingStatus='Cancelled' WHERE BookingID=? AND CustomerID=?");
    $s->bind_param('ii',$id,$cid); $s->execute();
}
$b=$conn->prepare('SELECT b.BookingID,b.BookingDate,b.BookingTime,b.BookingStatus,b.BookingAmount,s.ServiceName FROM bookings b INNER JOIN services s ON b.ServiceID=s.ServiceID WHERE b.CustomerID=? ORDER BY b.DateCreated DESC');
$b->bind_param('i',$cid); $b->execute(); $bookings=$b->get_result();
$n=$conn->prepare('SELECT Message,NotificationDate FROM notifications WHERE CustomerID=? ORDER BY NotificationDate DESC');
$n->bind_param('i',$cid); $n->execute(); $notes=$n->get_result();
?><!DOCTYPE html><html><head><title>Customer Dashboard</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="layout"><aside><h2 class="gold">Customer</h2><a class="active" href="customer_dashboard.php">My Bookings</a><a href="book.php">Book</a><a href="services.php">Services</a><a href="logout.php">Logout</a></aside><main class="dash"><h1>Welcome, <?php echo e($_SESSION['customer_name']); ?></h1><?php echo $notice; ?><h2>My Bookings</h2><table><tr><th>ID</th><th>Service</th><th>Date</th><th>Time</th><th>Amount</th><th>Status</th><th>Action</th></tr><?php if($bookings->num_rows==0): ?><tr><td colspan="7">No bookings yet.</td></tr><?php endif; ?><?php while($row=$bookings->fetch_assoc()): ?><tr><td><?php echo $row['BookingID']; ?></td><td><?php echo e($row['ServiceName']); ?></td><td><?php echo $row['BookingDate']; ?></td><td><?php echo $row['BookingTime']; ?></td><td>R<?php echo $row['BookingAmount']; ?></td><td><span class="badge"><?php echo $row['BookingStatus']; ?></span></td><td><a href="?cancel=<?php echo $row['BookingID']; ?>">Cancel</a></td></tr><?php endwhile; ?></table><h2>Notifications</h2><table><tr><th>Message</th><th>Date</th></tr><?php if($notes->num_rows==0): ?><tr><td colspan="2">No notifications yet.</td></tr><?php endif; ?><?php while($row=$notes->fetch_assoc()): ?><tr><td><?php echo e($row['Message']); ?></td><td><?php echo $row['NotificationDate']; ?></td></tr><?php endwhile; ?></table></main></div></body></html>
