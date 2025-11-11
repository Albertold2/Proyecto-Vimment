<?php
include_once 'includes/templates/header.php';
?>

<!--==========================
  primera seccion/ inicio
  ============================-->
<section id="about">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-12">
        <h3 class="section-title">Pagina de control</h3>
        <div class="section-title-divider"></div>
      </div>
    </div>
  </div>
</section>

<section id="subscribe">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-8">
        <h3 class="subscribe-title">Registre a su paciente</h3>
      </div>
      <div class="col-md-4 subscribe-btn-container">
        <a class="subscribe-btn" href="registropacientes.php">Registro</a>
      </div>
    </div>
  </div>
</section>

<section id="subscribepac">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-8">
        <h3 class="subscribe-titlepac">Pacientes registrados</h3>
        <div class="table-responsive">
        <table class="table table-bordered table-no-spacing">
          <thead>
            <tr>
              <th class="table-header">id</th>
              <th class="table-header">Nombre</th>
              <th class="table-header">Edad</th>
              <th class="table-header">Sexo</th>
              <th class="table-header">Discapacidad</th>
            </tr>
          </thead>
          <tbody>
            <?php

  $user = "root";
  $pass = "";
  $host = "localhost";
  $database = "dbvimment";
  $connection = mysqli_connect($host, $user, $pass, $database);

  // Verificar si la conexión se estableció correctamente
  if (!$connection) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
  }
            $query = "SELECT * FROM registropacientes";
            $resultado = mysqli_query($connection, $query);

            if (mysqli_num_rows($resultado) > 0) {
              while ($row = mysqli_fetch_assoc($resultado)) {
               echo "<tr>";
                  echo "<td>" . $row['id_paciente'] . "</td>";
                  echo "<td>" . $row['nombre'] . "</td>";
                  echo "<td>" . $row['edad'] . "</td>";
                  echo "<td>" . $row['sexo'] . "</td>";
                  echo "<td>" . $row['discapacidad'] . "</td>";
                  echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='4'>No se encontraron pacientes registrados.</td></tr>";
            }
            ?>
          </tbody>
        </table>
      </div>
      </div>
    </div>
  </div>
</section>
<section id="subscribeXD">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-12">
        <h3 class="subscribe-titleXD">Asignacion de ejercicios</h3>
      </div>
      <div class="col-md-4 subscribe-btn-containerXD">
        <a class="subscribe-btnXD" href="asigformulario.php">Entrar</a>
      </div>
    </div>
  </div>
</section>
<section id="subscribe">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-8">
        <h3 class="subscribe-title">Cambie su contraseña</h3>
      </div>
      <div class="col-md-4 subscribe-btn-container">
        <a class="subscribe-btn" href="contraseñacambioper.php">Cambie contraseña</a>
      </div>
    </div>
  </div>
</section>
<section id="subscribeXD">
  <div class="container wow fadeInUp">
    <div class="row">
      <div class="col-md-12">
        <h3 class="subscribe-titleXD">Control de pacientes</h3>
      </div>
      <div class="col-md-4 subscribe-btn-containerXD">
        <a class="subscribe-btnXD" href="progresospac2.php">Entrar</a>
      </div>
    </div>
  </div>
</section>

<?php
include_once 'includes/templates/footer.php';
?>
