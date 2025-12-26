<?php
$host = "localhost";
$user = "root";     
$pass = "";          
$db   = "Herald_db"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connection Success";
}
?>
