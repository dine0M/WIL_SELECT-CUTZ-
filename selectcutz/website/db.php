<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "selectcutz";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

function e($value){
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function get_settings($conn){

    $query = "SELECT * FROM site_settings LIMIT 1";

    $result = $conn->query($query);

    if($result && $result->num_rows > 0){
        return $result->fetch_assoc();
    }

    return [
        'SiteName' => 'SELECT CUTZ',
        'LogoPath' => 'assets/uploads/haircut1.jpeg'
    ];
}

?>