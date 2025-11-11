<?php include_once 'includes/templates/header.php';?>

  <!--==========================
  Contact Section
  ============================-->
 <form action="concambiopasspac.php" method="POST" style="text-align: center;">
        <div id="login-boxCC">
            <h1>Cambiar contraseña</h1> <!--El título de Inicio de sesión-->

                <div class="formCC">
                <div class="form-group"> <!--parte de la contraseña-->
                    <div class="itemCC">
                    <i class="fa fa-key" aria-hidden="true"></i>
                    <input type="password" placeholder="contraseña actual" name="vpassword" data-rule="required" data-msg="Porfavor, ingrese la contraseña actual"><div class="validation"></div> <!-- Entrada de contraseña usando el cuadro de texto de contraseña-->
                  </div>
                </div>
              </div>

                <div class="formCC">
                <div class="form-group"> <!--parte de la contraseña-->
                    <div class="itemCC">
                    <i class="fa fa-key" aria-hidden="true"></i>
                    <input type="password" placeholder="contraseña nueva" name="npassword" data-rule="required" data-msg="la contraseña no es valida"><div class="validation"></div> <!-- Entrada de contraseña usando el cuadro de texto de contraseña-->
                  </div>
                </div>
              </div>

                <div class="formCC">
                <div class="form-group"> <!--parte de la contraseña-->
                  <div class="itemCC">
                    <i class="fa fa-key" aria-hidden="true"></i>
                    <input type="password" placeholder="repita contraseña nueva" name="rpassword" data-rule="required" data-msg="la contraseña no coincide"><div class="validation"></div> <!-- Entrada de contraseña usando el cuadro de texto de contraseña-->
                </div>
              </div>
            </div>
            
            <button type="submit" name="btnenviar">Enviar</button><!--Botón de cambio de contraseña implementado con el botón-->
        </div>
    </form>

<?php include_once 'includes/templates/footer.php'; ?>