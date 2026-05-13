# Sistema de Gestión Universitaria (Arquitectura MVC)

Este es un sistema web académico desarrollado bajo el patrón de diseño **Modelo-Vista-Controlador (MVC)** utilizando PHP puro y programación orientada a objetos (POO). Permite la gestión de usuarios (administradores, profesores y estudiantes), autenticación segura y persistencia de datos.

## 🛠️ Requisitos del Sistema

Antes de clonar o ejecutar este proyecto, asegúrate de tener instalado el siguiente entorno local:

*   **Servidor Web:** Apache 2.4 o superior.
*   **Intérprete:** PHP 8.0 o superior (con las extensiones `mysqli` y `session` activas).
*   **Base de Datos:** MySQL 5.7 o MariaDB 10.4 (incluidos nativamente en XAMPP).
*   **Gestor de Dependencias:** Composer (opcional para el archivo `composer.json`).

---

## 📁 Estructura del Proyecto

El repositorio sigue una distribución estricta de responsabilidades dividida de la siguiente manera:

```text
Universidad/
│
├── app/
│   ├── config/       # Variables globales y credenciales de BD (database.php)
│   ├── Controllers/  # Lógica de negocio e intercepción de peticiones HTTP
│   ├── Models/       # Clases de POO, herencia y conexión directa a MySQL
│   └── Views/        # Interfaces de usuario en HTML y PHP (Bootstrap 5)
│
├── public/           # Punto de entrada único de la aplicación (index.php)
├── database/         # Scripts de inicialización SQL (sistema.sql)
└── README.md         # Documentación técnica del proyecto
```

---

## 🚀 Guía de Instalación y Despliegue Local

Sigue estos pasos detallados para ejecutar el proyecto en tu entorno de desarrollo local mediante XAMPP:

### 1. Ubicación del Proyecto
Ubica la carpeta raíz del proyecto dentro del directorio de despliegue de tu servidor local, comúnmente localizado en:
`C:\xampp\htdocs\Universidad`

### 2. Importación de la Base de Datos
1. Inicia los servicios de **Apache** y **MySQL** desde el Panel de Control de XAMPP.
2. Abre tu navegador e ingresa a `http://localhost/phpmyadmin/`.
3. Haz clic en la pestaña **Importar** (Import).
4. Selecciona el archivo de inicialización ubicado en la ruta `database/sistema.sql` (o en la raíz de tu proyecto).
5. Haz clic en **Continuar** para generar las tablas y la estructura relacional.

### 3. Configuración de Credenciales
Si configuraste una contraseña personalizada para tu servidor de MySQL, edita el archivo de configuración centralizado en:
`app/config/database.php`

```php
$host     = 'localhost';
$username = 'root';
$password = 'TU_CONTRASEÑA_AQUÍ';
$dbname   = 'sistema';
```

### 4. Ejecución en el Navegador
Una vez configurado, puedes interactuar con el sistema web ingresando a la siguiente URL local:
`http://localhost/Universidad/public/index.php`

---

## 🔒 Características de Seguridad Implementadas

*   **Contraseñas Encriptadas:** Almacenamiento seguro en la base de datos mediante el algoritmo de hash `password_hash()` de PHP con `PASSWORD_DEFAULT`.
*   **Mitigación de Inyección SQL:** Todas las interacciones con la base de datos se ejecutan utilizando **Sentencias Preparadas (`Prepared Statements`)** mediante el driver `mysqli`.
*   **Protección contra XSS:** Sanitización de datos de salida dinámicos en las vistas con la función `htmlspecialchars()`.
*   **Sesiones Seguras:** Regeneración de identificadores de sesión (`session_regenerate_id(true)`) al cambiar de estado de autenticación.
