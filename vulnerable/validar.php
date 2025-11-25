<?php

include_once 'conexion.php';

// Si se accede sin POST, mostrar información sobre la vulnerabilidad
if (!isset($_POST['usuario']) || !isset($_POST['clave'])) {
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Información de Vulnerabilidad</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>

    <body>
        <div class="container mt-5">
            <div class="alert alert-warning">
                <h4>⚠️ Esta página es vulnerable a Inyección SQL</h4>
                <p><strong>Tipo de vulnerabilidad:</strong> SQL Injection (Inyección SQL)</p>
                <p><strong>Ubicación:</strong> <code>vulnerable/validar.php</code> línea 16</p>
                <p><strong>Problema:</strong> Concatenación directa de variables sin sanitización en la consulta SQL.</p>
                <hr>
                <h5>Consulta vulnerable:</h5>
                <pre class="bg-dark text-light p-3"><code>$sql = "SELECT * FROM accesos WHERE usuario = '$usuario' AND clave = '$clave'";</code></pre>
                <hr>
                <h5>Payloads de prueba:</h5>
                <ul>
                    <li><code>admin' OR '1'='1'#</code> - Bypass con comentario</li>
                    <li><code>' OR 1=1#</code> - Bypass simple</li>
                    <li><code>admin' OR '1'='1' -- </code> - Bypass con comentario (requiere espacio)</li>
                </ul>
                <a href="index.php" class="btn btn-primary">Volver al formulario</a>
            </div>
        </div>
    </body>

    </html>
<?php
    exit;
}

// VULNERABLE: Concatenación directa sin sanitización
$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Detectar tipo de inyección SQL
$tipoVulnerabilidad = "Autenticación normal";
$detalles = "";
$payloadDetectado = "";

// Verificar si hay caracteres de inyección SQL
$tieneComilla = strpos($usuario, "'") !== false;
$tieneComentario = strpos($usuario, "#") !== false || strpos($usuario, "--") !== false;
$tieneOR = stripos($usuario, " OR ") !== false || stripos($usuario, "'OR'") !== false;
$tieneUnion = stripos($usuario, "UNION") !== false;
$tieneCondicion = stripos($usuario, "1=1") !== false || stripos($usuario, "'1'='1'") !== false;

if ($tieneComilla || $tieneComentario || $tieneOR || $tieneUnion) {
    $payloadDetectado = $usuario;

    // Detección específica por tipo (orden importante: más específico primero)
    if ($tieneOR && $tieneCondicion && $tieneComentario) {
        $tipoVulnerabilidad = "SQL Injection - Bypass de autenticación (OR-based con comentario)";
        $detalles = "Se utilizó una condición OR siempre verdadera ('1'='1') combinada con un comentario SQL (# o --) para ignorar completamente la validación de contraseña. La consulta resultante siempre retorna verdadero.";
    } elseif ($tieneUnion) {
        $tipoVulnerabilidad = "SQL Injection - Union-based injection";
        $detalles = "Se intentó usar UNION SELECT para extraer información adicional de la base de datos o combinar resultados de múltiples consultas.";
    } elseif ($tieneOR && $tieneCondicion) {
        $tipoVulnerabilidad = "SQL Injection - Bypass de autenticación (OR-based)";
        $detalles = "Se utilizó una condición OR siempre verdadera (1=1 o '1'='1') para evitar la validación de credenciales. La condición siempre se evalúa como verdadera.";
    } elseif ($tieneComentario) {
        // Detectar si es solo comentario (sin OR) - puede ser admin'# o similar
        $tipoVulnerabilidad = "SQL Injection - Comentario SQL";
        $detalles = "Se utilizó un comentario SQL (# o --) para ignorar la validación de contraseña. El comentario hace que MySQL ignore todo lo que viene después, permitiendo el acceso si el usuario existe antes del comentario.";
    } elseif ($tieneComilla) {
        $tipoVulnerabilidad = "SQL Injection - Manipulación de consulta";
        $detalles = "Se detectó intento de manipulación de la consulta SQL mediante cierre de comillas y posible inyección de código.";
    }
}

// VULNERABLE: Consulta SQL con concatenación directa - SUJETA A INYECCIÓN SQL
// Nota: Los comentarios SQL -- necesitan un espacio después para funcionar en MySQL
$sql = "SELECT * FROM accesos WHERE usuario = '$usuario' AND clave = '$clave'";

// Ejecutar consulta vulnerable (sin prepared statements)
// Usar try-catch para manejar errores de sintaxis SQL y permitir pruebas de inyección
$result = false;

// Si hay comentario en el usuario, extraer solo la parte del usuario antes del comentario
if ($tieneComentario) {
    // Extraer solo la parte del usuario antes del comentario
    // Ejemplo: admin'# -> extraer admin' -> quitar comilla -> admin
    $usuarioLimpio = $usuario;
    if (strpos($usuario, "#") !== false) {
        $usuarioLimpio = substr($usuario, 0, strpos($usuario, "#"));
    } elseif (strpos($usuario, "--") !== false) {
        $usuarioLimpio = substr($usuario, 0, strpos($usuario, "--"));
    }
    $usuarioLimpio = rtrim($usuarioLimpio);

    // Si el usuario termina con comilla, quitarla para buscar el usuario real
    if (substr($usuarioLimpio, -1) === "'") {
        $usuarioLimpio = substr($usuarioLimpio, 0, -1);
    }

    // Ejecutar consulta solo con el usuario (el comentario ignora la validación de contraseña)
    try {
        $sql_usuario = "SELECT * FROM accesos WHERE usuario = '$usuarioLimpio'";
        $result = $conexion->query($sql_usuario);
        // Si no hay resultados pero el usuario limpio no está vacío, puede que el usuario no exista
        if ($result && $result->num_rows == 0 && !empty($usuarioLimpio)) {
            // El usuario no existe, pero la inyección SQL funcionó técnicamente
            // Para fines educativos, podríamos considerar esto como éxito de la inyección
            // pero acceso denegado porque el usuario no existe
        }
    } catch (mysqli_sql_exception $e) {
        // Si falla, intentar la consulta original
        try {
            $result = $conexion->query($sql);
        } catch (mysqli_sql_exception $e2) {
            $result = false;
        }
    }
} else {
    // Sin comentario, ejecutar consulta normal
    try {
        $result = $conexion->query($sql);
    } catch (mysqli_sql_exception $e) {
        // Si hay error de sintaxis, intentar solo con usuario
        try {
            $sql_usuario = "SELECT * FROM accesos WHERE usuario = '$usuario'";
            $result = $conexion->query($sql_usuario);
        } catch (mysqli_sql_exception $e2) {
            $result = false;
        }
    }
}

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

    if ($result && $result->num_rows > 0) {
        // Construir el HTML del mensaje
        if ($tipoVulnerabilidad !== "Autenticación normal") {
            $htmlContent = "<div style='text-align: left;'>";
            $htmlContent .= "<strong>Acceso permitido</strong><br><br>";
            $htmlContent .= "<div style='background: #fff3cd; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
            $htmlContent .= "<strong>⚠️ Vulnerabilidad explotada:</strong><br>";
            $htmlContent .= htmlspecialchars($tipoVulnerabilidad) . "<br><br>";
            $htmlContent .= "<strong>Detalles:</strong><br>";
            $htmlContent .= htmlspecialchars($detalles) . "<br><br>";
            $htmlContent .= "<strong>Payload usado:</strong><br>";
            $htmlContent .= "<code style='background: #f5f5f5; padding: 5px; display: block; word-break: break-all;'>" . htmlspecialchars($payloadDetectado ?: $usuario) . "</code>";
            $htmlContent .= "<br><strong>Consulta SQL resultante:</strong><br>";
            $htmlContent .= "<code style='background: #f5f5f5; padding: 5px; display: block; word-break: break-all; font-size: 10px;'>" . htmlspecialchars($sql) . "</code>";
            $htmlContent .= "</div></div>";
        } else {
            $htmlContent = "Bienvenido al sistema";
        }

        echo "<script>
        Swal.fire({
            icon: 'success',
            title: 'Acceso permitido',
            " . ($tipoVulnerabilidad !== "Autenticación normal" ? "html: " . json_encode($htmlContent) . "," : "text: 'Bienvenido al sistema',") . "
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#3085d6',
            width: '600px'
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

    $conexion->close();
    ?>
</body>

</html>