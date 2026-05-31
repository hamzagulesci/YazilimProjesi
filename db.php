<?php
$host     = 'localhost';
$dbname   = 'kitap_satis';
$username = 'root';
$password = '';

$conn = new mysqli($host, $username, $password, $dbname);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<p style="color:red;text-align:center">Veritabanı bağlantı hatası: ' . $conn->connect_error . '</p>');
}
