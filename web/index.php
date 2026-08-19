<?php

$host = "db";
$user = "clinic_user";
$password = "clinic_pass";
$database = "clinicdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Kết nối MySQL thất bại: " . $conn->connect_error);
}

echo "Clinic Web OK<br>";
echo "Kết nối MySQL thành công!";

$conn->close();
?><?php echo 'Clinic Web OK'; ?>
