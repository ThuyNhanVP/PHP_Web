<?php

$servername = "localhost";
$username = "root";
$password = "";//Thay doi
$dbname = "db_webgiaydep";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Kết nối CSDL thất bại!']);
    exit;
}
?>

