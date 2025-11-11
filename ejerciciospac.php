<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['nombre'])) {
    // Redireccionar a la página de inicio de sesión si no ha iniciado sesión
    header("Location: sesion2.php");
    exit();
}

$mensaje = ""; // Variable para almacenar el mensaje
$asignacion = "";
$rutaImagen = "";
$ejercicioCompletado = false; // Variable para almacenar el estado de la casilla de verificación

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar los datos enviados desde el formulario
    if (isset($_FILES['imagen']) && isset($_POST['asignacion'])) {
        // Obtener los datos enviados desde el formulario
        $imagen = $_FILES['imagen'];
        $asignacion = $_POST['asignacion'];

        // Procesar la imagen y guardarla en una ubicación deseada
        $nombreImagen = $imagen['name'];
        $rutaImagen = "img/" . $nombreImagen;
        move_uploaded_file($imagen['tmp_name'], $rutaImagen);

        // Almacenar los valores en la sesión
        $_SESSION['asignacion'] = $asignacion;
        $_SESSION['rutaImagen'] = $rutaImagen;

        $mensaje = "Envío exitoso";
    } else {
        $mensaje = "Error en el envío";
    }

    // Establecer el estado de la casilla de verificación en una cookie
    $ejercicioCompletado = isset($_POST['ejercicio-completado']);
    setcookie('ejercicio-completado', $ejercicioCompletado ? 'true' : 'false', time() + 86400); // La cookie expira en 24 horas

    // Realizar la actualización en la base de datos
    if ($ejercicioCompletado) {
    $progreso = "hecho";
} else {
    $progreso = "nohecho";
}

// Realizar la conexión a la base de datos
$conexion = mysqli_connect('localhost', 'root', '', 'dbvimment');

if ($conexion) {
    // Obtener el ID del usuario en función de su nombre
    $nombreUsuario = $_SESSION['nombre'];
    $consultaId = "SELECT id_paciente FROM registropacientes WHERE nombre = '$nombreUsuario'";
    $resultadoId = mysqli_query($conexion, $consultaId);

    if ($resultadoId && mysqli_num_rows($resultadoId) > 0) {
        $fila = mysqli_fetch_assoc($resultadoId);
        $idUsuario = $fila['id_paciente'];

        // Actualizar el campo 'progreso' para el usuario correspondiente
        $consultaActualizar = "UPDATE registropacientes SET progreso = '$progreso' WHERE id_paciente = $idUsuario";
        mysqli_query($conexion, $consultaActualizar);
    }

    // Cerrar la conexión
    mysqli_close($conexion);
}
} else {
    // Verificar si existen datos almacenados en la sesión
    if (isset($_SESSION['asignacion']) && isset($_SESSION['rutaImagen'])) {
        // Obtener los valores de la sesión
        $asignacion = $_SESSION['asignacion'];
        $rutaImagen = $_SESSION['rutaImagen'];

        $mensaje = "Envío exitoso";
    } else {
        $mensaje = "Error en el envío";
    }

    // Verificar si la cookie está presente y establecer el estado de la casilla de verificación
    if (isset($_COOKIE['ejercicio-completado'])) {
        $ejercicioCompletado = $_COOKIE['ejercicio-completado'] === 'true';
    } else {
        $ejercicioCompletado = false; // Establecer el valor predeterminado si la cookie no está presente
    }
}
?>

<?php include_once 'includes/templates/header.php';?>

<section id="aboutDX">
  <div class="containerDX wow fadeInUp">
    <div class="rowDX">
      <div class="col-md-12">
        <h3 class="section-title">Ejercicios a realizar:</h3>
        <div class="section-title-divider"></div>
      </div>
    </div>
    <div class="rowDX">
      <div class="col-md-6 col-md-push-3 about-contentDX" style="text-align: center;">
        <?php
        if (!empty($mensaje)) {
          // Mostrar el mensaje junto con la imagen
          echo "<h1>$mensaje</h1>";
          echo "<p>Asignación: " . ($asignacion ? $asignacion : "") . "</p>";
          echo "<img src='" . ($rutaImagen ? $rutaImagen : "") . "' alt='Imagen enviada'>";
        } else {
          echo "<h1>Error en el envío</h1>";
        }
        ?>
        <form action="" method="POST">
          <label>
            <input type="checkbox" name="ejercicio-completado" <?php if ($ejercicioCompletado) echo 'checked'; ?>>
            He finalizado correctamente el ejercicio
          </label>
          <input type="submit" value="Enviar">
        </form>
        <a href="interfazpac.php" class="btn btn-primary">Volver al menú</a>
      </div>
    </div>
  </div>
</section>

<?php include_once 'includes/templates/footer.php';?>
