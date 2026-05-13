<?php
require_once '../Models/conexion.php';
require_once 'validar.php';

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['email'] ?? '';
    $clave  = $_POST['password'] ?? '';

    $errNombre = validarNombre($nombre);
    $errCorreo = validarCorreo($correo);
    $errClave  = validarContrasena($clave);

    if ($errNombre) $errores[] = $errNombre;
    if ($errCorreo) $errores[] = $errCorreo;
    if ($errClave)  $errores[] = $errClave;

    if (empty($errores)) {
        $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->bind_param("s", $correo);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errores[] = "El correo ya está registrado.";
        }
        $check->close();
    }

    if (empty($errores)) {
        $claveHash = password_hash($clave, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, clave) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $claveHash);

        if ($stmt->execute()) {
            header('Location: login.html');
            exit();
        } else {
            $errores[] = "Error al registrar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>