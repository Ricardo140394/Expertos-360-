<?php

require 'conexion.php';

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$correo = trim($_POST['correo']);
$password = $_POST['password'];
$confirmar = $_POST['confirmar'];

if($password != $confirmar){

    die("Las contraseñas no coinciden.");

}

$sql = "SELECT id FROM usuarios
        WHERE correo=:correo";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(':correo',$correo);

$stmt->execute();

if($stmt->rowCount()>0){

    die("Este correo ya está registrado.");

}

$passwordHash = password_hash($password,PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios

(nombre,apellido,correo,password)

VALUES

(:nombre,:apellido,:correo,:password)";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(':nombre',$nombre);
$stmt->bindParam(':apellido',$apellido);
$stmt->bindParam(':correo',$correo);
$stmt->bindParam(':password',$passwordHash);

if($stmt->execute()){

    header("Location: ingreso.html");

}else{

    echo "Error.";

}

?>