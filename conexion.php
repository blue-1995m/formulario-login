<?php

//datos de conexion a mysql

$servidor="localhost";
$usuario="root";
$password="";
$bd="formulario";

//se crea la conexion con la base de datos

$conn =new mysqli($servidor,$usuario,$password,$bd);

if($conn->connect_error){
    die("error de conexion: " . $conn->connect_error);
}
?>