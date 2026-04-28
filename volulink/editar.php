<?php
include("config/conexion.php");
$id = $_GET['id'];
if($_SERVER['REQUEST_METHOD'] == 'POST') {
 $nombre = $_POST['nombre'];
 $correo = $_POST['correo'];
 $apellido= $_POST["apellido"];
 $stmt = $conexion->prepare("UPDATE estudiantes SET nombre=?, correo=? , apellido=?
WHERE id=?");
 $stmt->bind_param("ssi", $nombre, $correo, $apellido, $id);
 $stmt->execute();
 header("Location: index.php?msg=actualizado");
 exit();
}
$resultado = $conexion->query("SELECT * FROM estudiantes WHERE id=$id");
$estudiante = $resultado->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
 <title>Editar estudiante</title>
 <style>
 body { font-family: Arial; padding: 20px; }
 input { padding: 8px; margin: 5px; }
 button { background: #ffc107; padding: 8px 15px; border: none; cursor:
pointer; }
 </style>
</head>
<body>
 <h2> Editar estudiante</h2>
 <form method="POST">
 <input name="nombre" value="<?php echo $estudiante['nombre']; ?>"
required>
 <input name="correo" value="<?php echo $estudiante['correo']; ?>"
required>
 <input name="apellido" value="<?php echo $estudiante['apellido']; ?>"
 required>
 <button>Actualizar</button>
 <a href="index.php">Cancelar</a>
 </form>
</body>
</html>