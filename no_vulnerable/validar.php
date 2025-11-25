<?php

include_once 'conexion.php';

if (!isset($_POST['usuario']) || !isset($_POST['clave'])) {
    header('Location: index.php');
    exit;
}

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM accesos WHERE usuario = ? AND clave = ?";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("ss", $usuario, $clave);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validando...</title>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    if ($result->num_rows > 0) {
        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Acceso permitido',
            text: 'Bienvenido al sistema',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#3085d6'
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>";
    } else {
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Acceso denegado',
            text: 'Usuario o contraseña incorrectos',
            confirmButtonText: 'Intentar de nuevo',
            confirmButtonColor: '#d33'
        }).then(() => {
            window.location.href = 'index.php';
        });
    </script>";
    }

    $stmt->close();
    $conexion->close();
    ?>
</body>

</html>

