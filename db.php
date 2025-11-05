<?php
// Koneksi ke database MySQL
$host = "localhost";
$user = "root";   // default XAMPP
$pass = "";
$db   = "todo_list";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?><?php
// debug on
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "todo_list";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    // tampilkan pesan jelas saat koneksi gagal
    die("Koneksi gagal: " . $conn->connect_error);
}
?>

