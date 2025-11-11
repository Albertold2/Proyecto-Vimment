<?php include_once 'includes/templates/header.php';?>

  <!--==========================
  Contact Section
  ============================-->
  <form action="conexionloginpac.php" method="POST" style="text-align: center;">
        <div id="login-box">
            <h1>Login</h1> <!--El título de Inicio de sesión-->

            <div class="form">
              <div class="form-group">
                <div class="item"> <!-- parte de nombre de usuario -->
                    <i class="fa fa-user-circle" aria-hidden="true"></i>
                    <input type="text" placeholder="usuario" name="nombre" data-rule="required" data-msg="Porfavor, ingrese un usuario"><div class="validation"></div> <!-- Entrada de nombre de usuario realizada por cuadro de texto -->
                </div>
              </div>

                <div class="item">
                <div class="form-group"> <! - parte de la contraseña ->
                    <i class="fa fa-key" aria-hidden="true"></i>
                    <input type="password" placeholder="Contraseña" name="contraseña" data-rule="required" data-msg="Porfavor, ingrese una contraseña"><div class="validation"></div> <!-- Entrada de contraseña usando el cuadro de texto de contraseña -->
                </div>
              </div>

            </div>
            
            <button type="submit" name="btningresar">Login</button><!--Botón de inicio de sesión implementado con el botón -->
            

        </div>
    </form>

  <?php include_once 'includes/templates/footer.php';?>
