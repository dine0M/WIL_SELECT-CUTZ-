<?php
header("Content-Type: application/json");
include "../db.php";

$totalCustomers = 0;
$totalBookings = 0;
$totalServices = 0;
$totalRevenue = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM customers");
if($result){ $totalCustomers = $result->fetch_assoc()["total"]; }

$result = $conn->query("SELECT COUNT(*) AS total FROM bookings");
if($result){ $totalBookings = $result->fetch_assoc()["total"]; }

$result = $conn->query("SELECT COUNT(*) AS total FROM services");
if($result){ $totalServices = $result->fetch_assoc()["total"]; }

$result = $conn->query("SELECT IFNULL(SUM(BookingAmount),0) AS total FROM bookings WHERE BookingStatus!='Cancelled'");
if($result){ $totalRevenue = $result->fetch_assoc()["total"]; }

$popular = [];
$result = $conn->query("SELECT s.ServiceName, COUNT(b.BookingID) AS TotalBookings, IFNULL(SUM(b.BookingAmount),0) AS Revenue 
                        FROM services s 
                        LEFT JOIN bookings b ON s.ServiceID=b.ServiceID 
                        GROUP BY s.ServiceID 
                        ORDER BY TotalBookings DESC");
if($result){
    while($row = $result->fetch_assoc()){
        $popular[] = $row;
    }
}

$customers = [];
$result = $conn->query("SELECT c.FullName, c.Email, COUNT(b.BookingID) AS TotalBookings 
                        FROM customers c 
                        LEFT JOIN bookings b ON c.CustomerID=b.CustomerID 
                        GROUP BY c.CustomerID");
if($result){
    while($row = $result->fetch_assoc()){
        $customers[] = $row;
    }
}

echo json_encode([
    "summary" => [
        "TotalCustomers" => $totalCustomers,
        "TotalBookings" => $totalBookings,
        "TotalServices" => $totalServices,
        "TotalRevenue" => $totalRevenue
    ],
    "popularServices" => $popular,
    "customerActivity" => $customers
]);
?>
