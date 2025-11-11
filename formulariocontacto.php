<?php include_once 'includes/templates/header.php';?>

<!--==========================
  Contact Section
  ============================-->

  <section id="contact">
    <div class="container wow fadeInUp">
      <div class="row">
        <div class="col-md-12">
          <h3 class="section-title">Contactanos</h3>
          <div class="section-title-divider"></div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-3 col-md-push-2">
          <div class="info">
            <div>
              <i class="fa fa-map-marker"></i>
              <p>Instituto Tecnologico Superior De Las Choapas<br>Las choapas, MX 96980</p>
            </div>

            <div>
              <i class="fa fa-envelope"></i>
              <p>info@choapas.tecnm.mx</p>
            </div>

            <div>
              <i class="fa fa-phone"></i>
              <p>+1 5589 55488 55s</p>
            </div>

          </div>
        </div>
        </div>

          <div class="col-md-5 col-md-push-2">
          <div class="form">
      <h1>Formulario de registro</h1>
    <form action="conectform.php" name="" method="POST">
      <table border="0" align="center">
        <tr>
          <td>
            Nombre:
          </td>
          <td>
            
            <label for="nombre"></label>
            <input type="text" name="nombre" id="name"  required  />
            
          </td>
        </tr>
        <tr>
          <td>
            email:
          </td>
          <td>
            
            <label for="email"></label>
            <input type="text" name="email" id="email"  required  />
          
          </td>
        </tr>
        <tr>
          <td>
            asunto:
          </td>
          <td>
            
            <label for="asunto"></label>
            <input type="text" name="asunto" id="asunto"   required />
          
          </td>
        </tr>
         <tr>
          <td>
            mensaje:
          </td>
          <td>
            
            <label for="mensaje"></label>
            <input type="text" name="mensaje" id="mensaje"   required />
          
          </td>
        </tr>
        <!--<tr>
          <td>
            Repetir contraseña:
          </td>
          <td>
            <label for="rep_pasword"></label>
            <input type="pasword" name="rep_contraseña" id="rep_pasword"  required />
          </td>
        </tr>-->
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td align="center">
            <input
              type="submit"
              name="enviar"
              id="enviar"
              value="Registrarse"
            />
          </td>
          <td align="center">
            <input type="reset" name="borrar" id="borrar" value="Restablecer" />
          </td>
        </tr>
      </table>
    </form>
      </div>
        </div>

    </div>
  </section>

<?php include_once 'includes/templates/footer.php';?>