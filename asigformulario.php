<?php include_once 'includes/templates/header.php';?>

<?php
session_start();

$user = "root";
$pass = "";
$host = "localhost";
$database = "dbvimment";
$connection = mysqli_connect($host, $user, $pass, $database);

// Verificar si la conexión se estableció correctamente
if (!$connection) {
  die("Error al conectar con la base de datos: " . mysqli_connect_error());
}

$mensaje = ''; // Variable para almacenar el mensaje

$query = "SELECT * FROM registropacientes";
$resultado = mysqli_query($connection, $query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Procesar los datos enviados desde el formulario

  // Obtener los datos enviados desde el formulario
  $imagen = $_FILES['imagen'];
  $asignacion = $_POST['asignacion'];

  // Procesar la imagen y guardarla en una ubicación deseada
  $nombreImagen = $imagen['name'];
  $rutaImagen = "img/" . $nombreImagen;
  move_uploaded_file($imagen['tmp_name'], $rutaImagen);

  $mensaje = 'Envío exitoso';

  if (isset($_POST['paciente'])) {
    $pacientesSeleccionados = $_POST['paciente'];
    foreach ($pacientesSeleccionados as $id_paciente) {
      // Tu código aquí que utiliza la variable $id_paciente

      // Por ejemplo, puedes realizar una consulta a la base de datos utilizando $id_paciente
      $query = "SELECT * FROM registropacientes WHERE id_paciente = $id_paciente";
      // Ejecutar la consulta y procesar los resultados
      $result = mysqli_query($connection, $query);
      // ...

      // Establecer las variables de sesión
      $_SESSION['asignacion'] = $asignacion;
      $_SESSION['rutaImagen'] = $rutaImagen;
    }
  } else {
    echo "Error: Variable \$id_paciente no definida.";
  }
}
?>

<form action="" method="POST" enctype="multipart/form-data" style="text-align: center;">
  <div id="login-boxXD">
    <h1>Asigne los ejercicios correspondientes</h1>
    <div class="formXD">
      <div class="form-group">
        <div class="itemXD">
          <label for="imagen"><i class="fa-solid fa-cubes" aria-hidden="true"></i> Imagen</label>
          <input type="file" id="imagen" name="imagen" accept="image/*" required><br>
        </div>
      </div>
    </div>
    <div class="formXD">
      <div class="form-group">
        <div class="itemXD">
          <label for="asignacion"><i class="fa-solid fa-terminal" aria-hidden="true"></i> Asignacion</label>
          <textarea id="asignacion" name="asignacion" required></textarea>
        </div>
      </div>
    </div>
    <button type="submit" name="btnenviar">Enviar</button>
    <br>
    <br>

    <div class="pacientes-registrados">
      <h2>Pacientes registrados:</h2>

      <?php
      // Generar dinámicamente los recuadros de los pacientes
      while ($row = mysqli_fetch_assoc($resultado)) {
        $id = $row['id_paciente'];
        $nombre = $row['nombre'];
      ?>

      <div class="paciente">
        <input type="checkbox" id="paciente<?php echo $id; ?>" name="paciente[]" value="<?php echo $id; ?>">
        <label for="paciente<?php echo $id; ?>"><?php echo $nombre; ?></label>
      </div>

      <?php
      }
      ?>

    </div>
    <div id="mensaje">
      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo $mensaje;
      }
      ?>
    </div>
  </div>
</form>


<?php include_once 'includes/templates/footer.php'; ?>
