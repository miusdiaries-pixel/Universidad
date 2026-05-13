<?php
require_once '../Models/conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit();
}

$correo = $_POST['email'] ?? '';
$clave  = $_POST['password'] ?? '';
$error  = '';

$stmt = $conn->prepare("SELECT nombre, clave FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($usuario = $resultado->fetch_assoc()) {
    if (password_verify($clave, $usuario['clave'])) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario['nombre'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "La contraseña no es correcta.";
    }
} else {
    $error = "El correo no está registrado.";
}
$stmt->close();
?>