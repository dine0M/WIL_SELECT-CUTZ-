<?php
session_start(); include 'db.php'; 
if(!isset($_SESSION['customer_id'])){
    header('Location: login.php?message=login_required'); exit;
}
$message=''; $selected=isset($_GET['service'])?intval($_GET['service']):0;
if($_SERVER['REQUEST_METHOD']=='POST'){
    $cid=intval($_SESSION['customer_id']);
    $sid=intval($_POST['service']);
    $date=$_POST['date'];
    $time=$_POST['time'];

    $sv=$conn->prepare('SELECT Price,ServiceName FROM services WHERE ServiceID=?');
    $sv->bind_param('i',$sid); $sv->execute(); $service=$sv->get_result()->fetch_assoc();
    if(!$service){$message='<div class="alert error">Selected service not found.</div>';}
    else{
        $amount=floatval($service['Price']);
        $chk=$conn->prepare("SELECT BookingID FROM bookings WHERE ServiceID=? AND BookingDate=? AND BookingTime=? AND BookingStatus!='Cancelled'");
        $chk->bind_param('iss',$sid,$date,$time); $chk->execute(); $chk->store_result();
        if($chk->num_rows>0){$message='<div class="alert error">This time slot is already booked. Please choose another time.</div>';}
        else{
            $status='Confirmed';
            $b=$conn->prepare('INSERT INTO bookings(CustomerID,ServiceID,BookingDate,BookingTime,BookingStatus,BookingAmount) VALUES(?,?,?,?,?,?)');
            $b->bind_param('iisssd',$cid,$sid,$date,$time,$status,$amount);
            if($b->execute()){
                $bid=$conn->insert_id;
                $msg='Your booking for '.$service['ServiceName'].' on '.$date.' at '.$time.' is confirmed.';
                $n=$conn->prepare('INSERT INTO notifications(CustomerID,BookingID,Message) VALUES(?,?,?)');
                $n->bind_param('iis',$cid,$bid,$msg); $n->execute();
                $p=$conn->prepare('INSERT INTO paymentstatus(BookingID,AmountDue,FinalAmount) VALUES(?,?,?)');
                $p->bind_param('idd',$bid,$amount,$amount); $p->execute();
                header('Location: customer_dashboard.php?booked=1'); exit;
            } else {$message='<div class="alert error">Booking failed: '.e($conn->error).'</div>';}
        }
    }
}
?><!DOCTYPE html><html><head><title>Book</title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include 'header.php'; ?><main class="page"><h2 class="title">Book Appointment</h2><div class="panel"><?php echo $message; ?><form method="POST"><label>Service</label><select name="service"><?php $r=$conn->query("SELECT * FROM services WHERE AvailabilityStatus='Available'"); while($row=$r->fetch_assoc()): $sel=$selected==$row['ServiceID']?'selected':''; ?><option value="<?php echo $row['ServiceID']; ?>" <?php echo $sel; ?>><?php echo e($row['ServiceName']); ?> - R<?php echo e($row['Price']); ?></option><?php endwhile; ?></select><label>Date</label><input type="date" name="date" required><label>Time</label><input type="time" name="time" required><button class="btn" type="submit">Confirm Booking</button></form></div></main><?php include 'footer.php'; ?></body></html>
