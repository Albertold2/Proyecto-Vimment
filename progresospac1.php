<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['nombre'])) {
    // Redireccionar a la página de inicio de sesión si no ha iniciado sesión
    header("Location: sesion2.php");
    exit();
}

$ejercicioCompletado = false; // Valor predeterminado si la casilla no está marcada

// Verificar si la cookie está presente y establecer el estado de la casilla de verificación
if (isset($_COOKIE['ejercicio-completado'])) {
    $ejercicioCompletado = $_COOKIE['ejercicio-completado'] === 'true';
}

include_once 'includes/templates/header.php';
?>

<section id="aboutDX">
  <div class="containerDX wow fadeInUp">
    <div class="rowDX">
      <div class="col-md-6 col-md-push-3 about-contentDX" style="text-align: center;">
        <h3 class="section-title">Progresos</h3>
        <div class="section-title-divider"></div>
        <h1><?php echo $_SESSION['nombre']; ?></h1>
        <div class="progress-bar-container">
          <div class="progress-bar-name">Asignacion1: MCE</div>
          <div class="progress-bar">
            <div class="progress-bar-percentage"><?php echo ($ejercicioCompletado ? '100%' : '0%'); ?></div>
            <div class="bar" style="width: <?php echo ($ejercicioCompletado ? '100%' : '0%'); ?>;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include_once 'includes/templates/footer.php';?>
