<?php
$conn = new mysqli("localhost", "root", "", "sistema");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
