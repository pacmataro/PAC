<?php 
//Activamos el almacenamiento en el buffer
ob_start();
session_start();
 
if (!isset($_SESSION["nombre"]))
{
  header("Location: login.html");
}
else
{
require 'header.php';
require_once "../config/global.php";

$conexion = @new mysqli(DB_HOST, DB_USERNAME,DB_PASSWORD,DB_NAME);

if ($conexion->connect_error) //verificamos si hubo un error al conectar, recuerden que pusimos el @ para evitarlo
{
    die('Error de conexión: ' . $conexion->connect_error); //si hay un error termina la aplicación y mostramos el error
}

$conexion->close(); //cerramos la conexión

if ($_SESSION['desahucios']==1)
{
?>
<!--Contenido-->
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        
        <!-- Main content -->
        <section class="content">
            <div class="row">
              <div class="col-md-12">
                  <div class="box">
                    <div class="box-header with-border">
                          <h1 class="box-title"> Desahucios <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Opciones</th>     <!-- // 01 -->
                          <th>#</th>            <!-- // 02 -->
                          <th>Alta</th>
                          <th>Afiliado</th>
                          <th>Nombre</th>
                          <th>Fecha</th>
                          <th>Hora</th>
                          <th>Notas</th>
                          <th>Estatus</th>
                          <th>FechaRep</th>
                          <th>Registro</th>      <!-- // 11 -->
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>#</th>
                          <th>Alta</th>
                          <th>Afiliado</th>
                          <th>Nombre</th>
                          <th>Fecha</th>
                          <th>Hora</th>
                          <th>Notas</th>
                          <th>Estatus</th>
                          <th>FechaRep</th>
                          <th>Registro</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 450px;" id="formularioregistros">
                      
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h1 class="box-title" style="font-size:17px; text-decoration:underline; text-decoration-color:blue;"> Datos </h1> 
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12" hidden>
                            <input type="text" class="form-control" name="id_desahucio" id="id_desahucio" readonly>
                          </div>

                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <label>Afiliado:</label>
                            <input type="text" class="form-control" name="id_afiliado" id="id_afiliado" required >
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>NombreAfil:</label>
                            <input type="text" class="form-control" name="nombreAfi" id="nombreAfi"  >
                          </div>
                          
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>FechaRegistro:</label>
                            <input type="text" class="form-control" name="fechaReg" id="fechaReg" required value="<?php date_default_timezone_set("Europe/Madrid"); echo date('Y/m/d h:i:sa'); ?>" readonly>
                          </div>

                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Notas:</label>
                            <textarea class="form-control" name="notas" id="notas"></textarea>
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>FechaDesahucio:</label>
                            <input type="date" class="form-control" name="fecha" id="fecha">
                          </div>

                          <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 text-center col-lg-push-4 col-md-push-4 col-sm-push-4 ">
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                              <label>Estatus:</label>
                              <select class="form-control" name="status" id="status">
                                <option value="" hidden=""></option>
                                <option value="programado">Programado</option>
                                <option value="reprogramado">Reprogramado</option>
                                <option value="ejecutado">Ejecutado</option>
                              </select>
                            </div>
                          </div>

                          <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 text-center col-lg-push-4 col-md-push-4 col-sm-push-4 ">
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12" id="fechaNueG" name="fechaNueG" hidden="">
                            <label>NuevaFecha:</label>
                            <input type="date" class="form-control" name="fechaRep" id="fechaRep" >
                          </div>
                          </div>
                          
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i></button> 

                          <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i>
                          </button> 
                        </div>                          
                      </form>
                    </div>
                    <!--Fin centro -->
                  </div><!-- /.box -->
              </div><!-- /.col -->
          </div><!-- /.row -->
      </section><!-- /.content -->

    </div><!-- /.content-wrapper -->
  <!--Fin-Contenido-->



<?php
}
else
{
  require 'noacceso.php';
}
require 'footer.php';
?>

<script type="text/javascript" src="scripts/desahucios.js"></script>

<body onkeypress="return pulsar(event)">
<script>
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>

    <!--Funciones PAC-->

<script type="text/javascript" >
  
  $(document).ready(function() {
    
    $("#id_afiliado").change(function(e) {
        limpiarc();

        $.getJSON("logica/verifAfi.php", {
            _idAfi : $("#id_afiliado").val() 
        }, 
          function(vAfi) {
            $.each(vAfi,function(i,nAfi) {
          $("#nombreAfi").val(nAfi.nombre);
        })
      })
    })
  })

</script>


<script type="text/javascript" >
  $(document).ready(function(){
    $("#status").change(function(e) {
      if (($("#status").val())=="reprogramado") {
        $("#fechaNueG").show();
      }else{
        $("#fechaNueG").hide();
      }
    })
  })
</script>


<?php 
}
ob_end_flush();
?>