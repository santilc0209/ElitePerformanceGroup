<?php
// Recibir datos del formulario
$nombre = trim($_POST['nombre']);
$email = trim($_POST['email']);
$mensaje = trim($_POST['mensaje']);

// Fecha y hora del registro
$fecha = date("Y-m-d H:i:s");

// Estructura del registro
$registro = "=========================\n";
$registro .= "Fecha: $fecha\n";
$registro .= "Nombre: $nombre\n";
$registro .= "Email: $email\n";
$registro .= "Mensaje: $mensaje\n";
$registro .= "=========================\n\n";

// Guardar en el archivo
$archivo = "contactos.txt";
file_put_contents($archivo, $registro, FILE_APPEND | LOCK_EX);

// Mensaje de confirmación
echo "<script>alert('¡Gracias! Tus datos han sido guardados.'); window.location.href='index.html';</script>";
?>
