<?php
session_start();
if(!isset($_SESSION['usuario'])){
 header("Location: login.php");
 exit();
}
include("config/conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
 <meta charset="UTF-8">
 <title>Panel Escolar</title>
 <style>
 body {
 font-family: Arial;
 background: #f0f2f5;
 margin: 0;
 padding: 20px;
 }
 .container {
 max-width: 1000px;
 margin: 0 auto;
 background: white;
 border-radius: 10px;
 padding: 20px;
 box-shadow: 0 2px 10px rgba(0,0,0,0.1);
 }
 .header {
 display: flex;
 justify-content: space-between;
 align-items: center;
 border-bottom: 2px solid #667eea;
 padding-bottom: 15px;
 margin-bottom: 20px;
 }
 .btn-logout {
 background: #dc3545;
 color: white;
 padding: 8px 15px;
 text-decoration: none;
 border-radius: 5px;
 }
 .form-section {
 background: #f8f9fa;
 padding: 20px;
 border-radius: 8px;
 margin-bottom: 30px;
 }
 input {
 padding: 8px;
 margin: 5px;
 border-radius: 5px;
 border: 1px solid #ccc;
 }
 button {
 background: #28a745;
 color: white;
 padding: 8px 15px;
 border: none;
 border-radius: 5px;
 cursor: pointer;
 }
 table {
 width: 100%;
 border-collapse: collapse;
 }
 th, td {
 padding: 12px;
 text-align: left;
 border-bottom: 1px solid #ddd;
 }
 th {
 background: #667eea;
 color: white;
 }
 .btn-edit {
 background: #ffc107;
 color: #333;
 padding: 5px 10px;
 text-decoration: none;
 border-radius: 3px;
 }
 .btn-delete {
 background: #dc3545;
 color: white;
 padding: 5px 10px;
 text-decoration: none;
 border-radius: 3px;
 }
 .alert {
 padding: 12px;
 border-radius: 5px;
 margin-bottom: 20px;
 }
 .alert.success {
 background: #d4edda;
 color: #155724;
 }
 .alert.error {
 background: #f8d7da;
 color: #721c24;
 }
 </style>
</head>
<body>
 <div class="container">
 <div class="header">
 <h1> Proyecto de grado 11 desarrollo </h1>
 <div>
 Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>
 <a href="logout.php" class="btn-logout">Cerrar sesión</a>
 </div>
 </div>
 <div class="form-section">
 <h2> Agregar estudiante</h2>
 <form action="agregar.php" method="POST">
 <input name="nombre" placeholder="Nombre" required>
 <input name="correo" placeholder="Correo" required>
 <input name="apellido" placeholder="apellido" required>
 <button>Guardar</button>
 </form>
 </div>
 <h2> Lista de estudiantes</h2>
 <table>
 <thead>

<tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th><th>apellido</tr>
 </thead>
 <tbody>
 <?php
 $resultado = $conexion->query("SELECT * FROM estudiantes ORDER
BY id DESC");
 while($fila = $resultado->fetch_assoc()):
 ?>
 <tr>
 <td><?php echo $fila['id']; ?></td>
 <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
 <td><?php echo htmlspecialchars($fila['correo']); ?></td>
 <td><?php echo htmlspecialchars($fila['apellido']); ?></td>
 <td>
    <td>
 <a href="editar.php?id=<?php echo $fila['id']; ?>" class="btnedit"> Editar</a>
 <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="btndelete" onclick="return confirm('¿Eliminar?')"> Eliminar</a>
 </td>
 </tr>
 <?php endwhile; ?>
 </tbody>
 </table>
 </div>
</body>
</html>