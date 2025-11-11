<?php
//Esta linea es para incluir el archivo con las variables
    include «bd_conexion.php»  
/* CONECTAR CON BASE DE DATOS **************** */  
   
/* ********************************************** */
//REALIZAR CONSULTA
$sql = «INSERT INTO tbl_contacto VALUES (NULL,'».$_POST[‘nombre’].»','»
            .$_POST[‘email’].»‘','».$_POST[‘asunto’].»‘','».$_POST[‘mensaje’].»‘')»;
                $result = mysql_query($sql);
                if (! $result){
                               echo «La consulta SQL contiene errores.».mysql_error();
                               exit();
                }else {echo «<center><font color=’RED’>DATOS INSERTADOS CORRECTAMENTE</font><a
ref=’formulariocontacto.php’>Volver</a&gt;'»;
                }
?>