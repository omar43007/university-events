<?php
$host = 'localhost';
$dbname = 'bwp501_project';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    echo "فشل الاتصال: " . $conn->connect_error;
} 


?>