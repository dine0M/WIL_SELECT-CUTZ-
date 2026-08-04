<?php
header("Content-Type: application/json");
include "../db.php";

$site = get_settings($conn);

echo json_encode([
    "SiteName" => $site["SiteName"] ?? "SELECT CUTZ",
    "LogoPath" => $site["LogoPath"] ?? "assets/uploads/logo.jpg",
    "OwnerName" => $site["OwnerName"] ?? "Tshego",
    "OwnerTitle" => $site["OwnerTitle"] ?? "Founder & Professional Barber",
    "OwnerBio" => $site["OwnerBio"] ?? "SELECT CUTZ is a modern barber and salon business focused on quality grooming, convenient bookings, and customer satisfaction.",
    "OwnerPhoto" => $site["OwnerPhoto"] ?? "assets/uploads/owner.jpeg",
    "ContactEmail" => $site["ContactEmail"] ?? "tshegofatso@gmail.com",
    "ContactPhone" => $site["ContactPhone"] ?? "+27 64 842 6381",
    "Address" => $site["Address"] ?? "Container 12, 344 Francis Baard St, Pretoria Central, Pretoria, 0002, South Africa",
    "BusinessHours" => $site["BusinessHours"] ?? "Mon - Sat: 08:00 - 18:00"
]);
?>
