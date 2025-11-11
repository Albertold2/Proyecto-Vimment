<?php include_once 'includes/templates/header.php';?>

<!--==========================
  Contact Section
  ============================-->
  <form action="conregistropac.php" method="POST" style="text-align: center;">
        <div id="login-box">
            <h1>Registro de pacientes</h1> <!--El título de Inicio de sesión-->

            <div class="form">
              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                    <input type="text" placeholder="nombre" name="nombre" data-rule="required" data-msg="Profavor, ingrese un nombre"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa-solid fa-cake-candles" aria-hidden="true"></i>
                    <input type="text" placeholder="edad" name="edad" data-rule="required" data-msg="Porfavor, ingrese la edad del paciente"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa-solid fa-venus-mars" aria-hidden="true"></i>
                    <input type="text" placeholder="sexo" name="sexo" data-rule="required" data-msg="Porfavor, ingrese el sexo del paciente"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa fa-wheelchair" aria-hidden="true"></i>
                    <input type="text" placeholder="discapacidad" name="discapacidad" data-rule="required" data-msg="Porfavor, ingrese la discapacidad del paciente"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa fa-key" aria-hidden="true"></i>
                    <input type="text" placeholder="contraseña" name="contraseña" data-rule="required" data-msg="Porfavor, ingrese la clave de acceso del paciente"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

            </div>
            
            <button type="submit" name="btningresar">Registrar</button><!--Botón de inicio de sesión implementado con el botón -->
            

        </div>
    </form>

  <?php include_once 'includes/templates/footer.php';?>