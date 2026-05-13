<?php

function validarNombre($nombre) {
    if (empty($nombre)) {
        return "El nombre es obligatorio";
    }
    return "";
}

function validarCorreo($correo) {
    if (empty($correo)) {
        return "El correo es obligatorio";
    }
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return "Correo no válido";
    }
    return "";
}

function validarContrasena($clave) {
    if (empty($clave)) {
        return "La contraseña es obligatoria";
    }
    if (strlen($clave) < 6) {
        return "La contraseña debe tener mínimo 6 caracteres";
    }
    if (!preg_match('/[A-Z]/', $clave)) {
        return "La contraseña debe tener al menos una letra mayúscula";
    }
    if (!preg_match('/[a-z]/', $clave)) {
        return "La contraseña debe tener al menos una letra minúscula";
    }
    if (!preg_match('/[0-9]/', $clave)) {
        return "La contraseña debe tener al menos un número";
    }
    if (!preg_match('/[\W_]/', $clave)) {
        return "La contraseña debe tener al menos un símbolo";
    }
    return "";
}
?>
