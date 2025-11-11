<?php
session_start();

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

// Obtenemos los valores del formulario
$usuario = $_POST["usuario"];
$pass = $_POST["pass"];

// Realizamos una consulta para verificar los datos de inicio de sesión
$instruccion_SQL = "SELECT * FROM loginper where usuario = '$usuario' AND pass = '$pass'";
$resultado = mysqli_query($connection, $instruccion_SQL);

if (!$resultado) {
    echo "No se ha podido realizar la consulta: " . mysqli_error($connection);
    exit();
}

// Verificamos si se encontró un registro con los datos de inicio de sesión
if (mysqli_num_rows($resultado) > 0) {
    // Almacenar el usuario en la sesión
    $_SESSION['usuario'] = $usuario;
    
    // Redireccionar a otra página
    header("Location: interfazper.php");
    exit();
} else {
    echo "Credenciales de inicio de sesión inválidas";
}

mysqli_close($connection);

echo '<a href="sesion1.php">Volver Atrás</a>';
?>