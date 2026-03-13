<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "INSERT INTO usuarios(nombre,correo,contrasena)
VALUES('$nombre','$correo','$contrasena')";

if($conn->query($sql) === TRUE){

echo "Usuario registrado correctamente";
echo "<br><a href='iniciar-sesion.html'>Ir al login</a>";

}else{

echo "Error: " . $conn->error;

}

?>