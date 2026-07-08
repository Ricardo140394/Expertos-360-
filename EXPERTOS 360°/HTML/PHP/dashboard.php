<?php

session_start();

if (!isset($_SESSION['id'])) {

    header("Location: ingreso.html");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Panel de Usuario</title>

</head>

<body>

<h1>

Bienvenido

<?php

echo $_SESSION['nombre']." ".$_SESSION['apellido'];

?>

</h1>

<p>

Correo:

<?php

echo $_SESSION['correo'];

?>

</p>

<a href="logout.php">

Cerrar Sesión

</a>

</body>

</html>