<?php

session_start();

require 'conexion.php';

$correo = trim($_POST['correo']);
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios
        WHERE correo = :correo";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(':correo', $correo);

$stmt->execute();

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario) {

    if (password_verify($password, $usuario['password'])) {

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['apellido'] = $usuario['apellido'];
        $_SESSION['correo'] = $usuario['correo'];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Contraseña incorrecta.";

    }

} else {

    echo "El usuario no existe.";

}

?>