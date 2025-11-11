<?php

$user = "root";
$pass = "";
$host = "localhost";
$database = "dbvimment";

// Conectar a la base de datos
$connection = mysqli_connect($host, $user, $pass, $database);

// Verificar la conexión
if (!$connection) {
    echo "No se ha podido conectar con el servidor: " . mysqli_connect_error();
    exit();
}

echo "<b><h3>Hemos conectado al servidor</h3></b>";

// Obtener los datos del formulario
$nombre = $_POST["nombre"];
$edad = $_POST["edad"];
$sexo = $_POST["sexo"];
$discapacidad = $_POST["discapacidad"];
$contraseña = $_POST["contraseña"];

// Insertar los datos en la tabla "registropacientes"
$instruccion_SQL = "INSERT INTO registropacientes (nombre, edad, sexo, discapacidad, contraseña)
                    VALUES ('$nombre', '$edad', '$sexo', '$discapacidad', '$contraseña')";

if (mysqli_query($connection, $instruccion_SQL)) {
    echo "Paciente registrado exitosamente";
} else {
    echo "No se pudo guardar el paciente: " . mysqli_error($connection);
}

mysqli_close($connection);

echo '<a href="interfazper.php">Regresar al menú</a>';
?>
