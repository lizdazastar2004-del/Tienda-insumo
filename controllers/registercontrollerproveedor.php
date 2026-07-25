<?php
session_start();
require_once __DIR__ . '/../models/Proveedor.php';

function mostrarAlerta($type, $title, $text, $redirectUrl) {
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Procesando...</title>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body {
                background-color: #0f172a;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: '{$type}',
                title: '{$title}',
                text: '{$text}',
                confirmButtonColor: '#10b981',
                background: '#1e293b',
                color: '#fff'
            }).then(() => {
                window.location.href = '{$redirectUrl}';
            });
        </script>
    </body>
    </html>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nit = $_POST['nit'] ?? '';
    $razon_social = $_POST['razon_social'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';
    $estado = $_POST['estado'] ?? '';

   if (empty($nit)) die("NIT vacío");
   if (empty($razon_social)) die("Razón social vacía");
   if (empty($direccion)) die("Dirección vacía");
   if (empty($telefono)) die("Teléfono vacío");
   if (empty($email)) die("Email vacío");
   if (empty($estado)) die("Estado vacío");
    

    $proveedorModel = new Proveedor();

    if ($proveedorModel->emailExiste($email)) {
        mostrarAlerta('error', 'Correo registrado', 'El email ya está registrado.', '../views/auth/register.php');
    }

    if ($proveedorModel->nitExiste($nit)) {
        mostrarAlerta('error', 'NIT registrado', 'El NIT ya está registrado.', '../views/auth/register.php');
    }

    // Registrar proveedor
    $registrado = $proveedorModel->registrar($nit, $razon_social, $direccion, $telefono, $email, $estado );

    if ($registrado) {
        mostrarAlerta(
    'success','¡Registro Exitoso!','Proveedor registrado correctamente.','../views/admin/proveedores.php');
    } else {
        mostrarAlerta('error', 'Error de registro', 'Hubo un error al registrar. Verifica tu conexión o intenta más tarde.', '../views/auth/register.php');
    }
} else {
    header("Location: ../views/auth/register.php");
    exit();
}
?>