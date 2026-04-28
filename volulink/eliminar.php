<?php
include("config/conexion.php");
$id = $_GET['id'];
$conexion->query("DELETE FROM estudiantes WHERE id=$id");
header("Location: index.php?msg=eliminado");