<?php include_once 'includes/templates/header.php';?>

<section id="aboutDX">
  <div class="containerDX wow fadeInUp">
    <div class="rowDX">
      <div class="col-md-6 col-md-push-3 about-contentDX" style="text-align: center;">
        <h3 class="section-title">Progresos</h3>
        <div class="section-title-divider"></div>

        <?php
        // Realizar la conexión a la base de datos
        $conexion = mysqli_connect('localhost', 'root', '', 'dbvimment');

        if ($conexion) {
          // Obtener los registros de usuarios
          $consultaUsuarios = "SELECT nombre, progreso FROM registropacientes";
          $resultadoUsuarios = mysqli_query($conexion, $consultaUsuarios);

          // Mostrar una gráfica por cada usuario registrado
          while ($filaUsuario = mysqli_fetch_assoc($resultadoUsuarios)) {
            $nombreUsuario = $filaUsuario['nombre'];
            $progresoUsuario = $filaUsuario['progreso'];

            // Calcular el porcentaje y el ancho de la barra de progreso
            $porcentaje = $progresoUsuario === 'hecho' ? 100 : 0;
            $anchoBarra = $porcentaje . '%';

            echo "<h1>$nombreUsuario</h1>";
            echo "<div class='progress-bar-container'>";
            echo "<div class='progress-bar-name'>Asignacion1: MCE</div>";
            echo "<div class='progress-bar'>";
            echo "<div class='progress-bar-percentage'>$porcentaje%</div>";
            echo "<div class='bar' style='width: $anchoBarra;'></div>";
            echo "</div>";
            echo "</div>";
          }

          // Cerrar la conexión
          mysqli_close($conexion);
        }
        ?>

      </div>
    </div>
  </div>
</section>

<?php include_once 'includes/templates/footer.php';?>
