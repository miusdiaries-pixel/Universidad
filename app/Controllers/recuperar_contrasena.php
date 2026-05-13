<?php
require_once '../Models/conexion.php';

$mensaje = '';
$tipoAlerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['email'] ?? '';

    if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Ingresa un correo válido.";
        $tipoAlerta = "danger";
    } else {
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $token   = bin2hex(random_bytes(32));
            $expira  = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $del = $conn->prepare("DELETE FROM tokens_recuperacion WHERE email = ?");
            $del->bind_param("s", $correo);
            $del->execute();
            $del->close();

            $ins = $conn->prepare("INSERT INTO tokens_recuperacion (email, token, expira) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $correo, $token, $expira);
            $ins->execute();
            $ins->close();

            $mensaje = "Se ha generado un enlace de recuperación. Enlace: <a href='nueva_contrasena.php?token=" . htmlspecialchars($token) . "'>Restablecer contraseña</a>";
            $tipoAlerta = "success";
        } else {
            $mensaje = "El correo no está registrado.";
            $tipoAlerta = "danger";
        }
        $stmt->close();
    }
}
?>
