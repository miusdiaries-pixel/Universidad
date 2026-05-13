<?php
require_once '../Models/conexion.php';

$token   = $_GET['token'] ?? '';
$mensaje = '';
$tipoAlerta = '';
$tokenValido = false;

if (empty($token)) {
    $mensaje = "Token inválido.";
    $tipoAlerta = "danger";
} else {
    $stmt = $conn->prepare("SELECT email FROM tokens_recuperacion WHERE token = ? AND expira > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $tokenValido = true;
        $fila = $resultado->fetch_assoc();
        $correo = $fila['email'];
    } else {
        $mensaje = "El enlace es inválido o ha expirado.";
        $tipoAlerta = "danger";
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValido) {
    require_once 'validar.php';

    $clave        = $_POST['password'] ?? '';
    $claveConfirm = $_POST['password_confirm'] ?? '';
    $errClave     = validarContrasena($clave);

    if ($errClave) {
        $mensaje    = $errClave;
        $tipoAlerta = "danger";
    } elseif ($clave !== $claveConfirm) {
        $mensaje    = "Las contraseñas no coinciden.";
        $tipoAlerta = "danger";
    } else {
        $claveHash = password_hash($clave, PASSWORD_DEFAULT);

        $upd = $conn->prepare("UPDATE usuarios SET clave = ? WHERE email = ?");
        $upd->bind_param("ss", $claveHash, $correo);
        $upd->execute();
        $upd->close();

        $del = $conn->prepare("DELETE FROM tokens_recuperacion WHERE token = ?");
        $del->bind_param("s", $token);
        $del->execute();
        $del->close();

        $mensaje     = "Contraseña actualizada correctamente.";
        $tipoAlerta  = "success";
        $tokenValido = false;
    }
}
?>

