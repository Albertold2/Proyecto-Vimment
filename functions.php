<?php
function obtenerUsuarios() {
    $usuarios = array();

    // Conectarse a la base de datos
    $conexion = new mysqli('localhost', 'root', '', 'dbvimment');

    // Verificar si hubo un error en la conexión
    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    // Consultar los usuarios y sus progresos desde la tabla "registropacientes"
    $query = "SELECT nombre, progreso FROM registropacientes";
    $result = $conexion->query($query);

    // Verificar si se obtuvieron resultados
    if ($result->num_rows > 0) {
        // Recorrer los resultados y crear el arreglo de usuarios
        while ($row = $result->fetch_assoc()) {
            $usuario = array(
                'nombre' => $row['nombre'],
                'progreso' => $row['progreso']
            );

            // Agregar el usuario al arreglo de usuarios
            $usuarios[] = $usuario;
        }
    }

    // Cerrar la conexión a la base de datos
    $conexion->close();

    return $usuarios;
}

?>