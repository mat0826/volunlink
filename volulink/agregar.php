<?php
include ("config/conexion.php");
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$apellido = $_POST['apellido'];
$stmt = $conexion->prepare("INSERT INTO estudiantes(nombre, correo,apellido) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $correo, $apellido);
$stmt->execute();
header("Location: index.php?msg=agregado");
?> 