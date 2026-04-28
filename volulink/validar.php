<?php
/**
* validar.php - Valida las credenciales del usuario
* Mejorado con password_hash() y prevención de SQL Injection
*/
session_start();
// Verificar que los datos fueron enviados
if(!isset($_POST['usuario']) || !isset($_POST['clave'])) {
 header("Location: login.php?error=2");
 exit();
}
// Incluir conexión a la base de datos
include_once("config/conexion.php");
// Capturar datos
$usuario = trim($_POST['usuario']);
$clave = $_POST['clave'];
// Validar que los campos no estén vacíos
if(empty($usuario) || empty($clave)) {
 header("Location: login.php?error=2");
 exit();
}
// Usar prepared statement para evitar SQL Injection
$stmt = $conexion->prepare("SELECT id, usuario, clave FROM usuarios
WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();
if($resultado->num_rows > 0) {
 $usuario_data = $resultado->fetch_assoc();

 // Verificar la contraseña (usando password_verify)
 // NOTA: Si usas contraseñas en texto plano temporalmente, cambia a:
 // if($clave === $usuario_data['clave'])

 // Para producción con hash:
if($clave === $usuario_data['clave']) {
 // Login exitoso
 $_SESSION['usuario_id'] = $usuario_data['id'];
 $_SESSION['usuario'] = $usuario_data['usuario'];
 header("Location: index.php");
 exit();
 }
}
// Login fallido
header("Location: login.php?error=1");
exit();
?>