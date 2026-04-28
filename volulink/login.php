<?php
session_start();
// Si ya hay una sesión activa, redirigir al index
if(isset($_SESSION['usuario'])) {
 header("Location: index.php");
 exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Login - Sistema Escolar</title>
 <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
 <div class="login-container">
 <div class="login-box">
 <img src="https://cdn-icons-png.flaticon.com/512/3064/3064197.png"
alt="Logo" class="logo">
 <h2>Iniciar Sesión</h2>

 <?php if(isset($_GET['error'])): ?>
 <div class="alert error">
 <?php
 switch($_GET['error']) {
 case '1':
 echo " Usuario o contraseña incorrectos";
 break;
 case '2':
 echo " Por favor complete todos los campos";
 break;
 default:
 echo " Error al iniciar sesión";
 }
 ?>
 </div>
 <?php endif; ?>

 <form action="validar.php" method="POST">
 <div class="input-group">
 <input type="text" name="usuario" placeholder="Usuario" required>
 </div>
 <div class="input-group">
 <input type="password" name="clave" placeholder="Contraseña"
required>
 </div>
 <button type="submit" class="btn-login">Ingresar</button>
 </form>
 </div>
 </div>
</body>
</html>