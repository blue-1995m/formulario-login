<?php

include("conexion.php");

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios 
WHERE correo='$correo' AND contrasena='$contrasena'";

$resultado = $conn->query($sql);

if($resultado->num_rows > 0){

echo "Inicio de sesión correcto";


}else{

echo "Correo o contraseña incorrectos";

}

?>