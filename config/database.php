<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'kasku_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    exit('Koneksi database gagal. Pastikan MySQL aktif dan database sudah diimpor.');
}

$conn->set_charset('utf8mb4');
