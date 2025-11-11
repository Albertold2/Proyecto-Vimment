<?php
session_start(); // Asegúrate de incluir esta línea para iniciar la sesión

include_once 'includes/templates/header.php';

// Obtener los valores de los campos de contraseña
$contraseñaActual = $_POST["vpassword"];
$nuevaContraseña = $_POST["npassword"];
$repetirContraseña = $_POST["rpassword"];

// Verificar que las contraseñas coincidan
if ($nuevaContraseña !== $repetirContraseña) {
    echo "Las contraseñas no coinciden. Por favor, inténtelo de nuevo.";
    exit();
}

// Validamos datos del servidor
$user = "root";
$pass = "";
$host = "localhost";

// Conectamos a la base de datos
$connection = mysqli_connect($host, $user, $pass);

// Verificamos la conexión a la base de datos
if (!$connection) {
    echo "No se ha podido conectar con la base de datos: " . mysqli_connect_error();
    exit();
}

// Indicamos el nombre de la base de datos
$dbname = "dbvimment";

// Seleccionamos la base de datos
$db_selected = mysqli_select_db($connection, $dbname);

if (!$db_selected) {
    echo "No se ha podido encontrar la base de datos: " . mysqli_error($connection);
    exit();
}

// Obtenemos el usuario actual de la sesión
$nombre = $_SESSION['nombre'];

// Realizar la actualización de contraseña en la base de datos
$instruccion_SQL = "UPDATE registropacientes SET contraseña = '$nuevaContraseña' WHERE nombre = '$nombre' AND contraseña = '$contraseñaActual'";
$resultado = mysqli_query($connection, $instruccion_SQL);

if (!$resultado) {
    echo "Error al actualizar la contraseña: " . mysqli_error($connection);
    exit();
}

// Verificar si se realizó la actualización correctamente
if (mysqli_affected_rows($connection) > 0) {
    echo "Contraseña actualizada exitosamente.";
} else {
    echo "Error al actualizar la contraseña. Usuario no encontrado o contraseña incorrecta.";
}

mysqli_close($connection);
echo '<a href="interfazpac.php">Volver Atrás</a>';


include_once 'includes/templates/footer.php';
?>
