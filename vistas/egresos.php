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
$sql="SELECT monto AS saldo FROM saldo WHERE id_saldo=(SELECT MAX(id_saldo) FROM saldo WHERE condicion=1)";
$result = $conexion->query($sql); //usamos la conexion para dar un resultado a la variable

if ($result->num_rows > 0) //si la variable tiene al menos 1 fila entonces seguimos con el codigo
{
    $id=$result->fetch_object();
    $saldo=$id->saldo;
}
else
{
    $saldo="S/R";
}

$conexion->close(); //cerramos la conexión

if ($_SESSION['egresos']==1)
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
                          <h1 class="box-title"> Egresos <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button><br><br>Disponible <b><?php echo $saldo ?>€</b> </h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Opciones</th>
                          <th>#OrdComp</th>
                          <th>Monto</th>
                          <th>Tipo</th>
                          <th>Fecha</th>
                          <th>Notas</th>
                          <th>Estatus</th>
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>#OrdComp</th>
                          <th>Monto</th>
                          <th>Tipo</th>
                          <th>Fecha</th>
                          <th>Notas</th>
                          <th>Estatus</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 450px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h1 class="box-title" style="font-size:17px; text-decoration:underline; text-decoration-color:blue;"> Datos </h1> 
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12" hidden>
                            <input type="text" class="form-control" name="id_egreso" id="id_egreso" readonly>
                          </div>
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <label>id_orden:</label>
                            <input type="text" class="form-control" name="id_orden" id="id_orden" required >
                          </div>
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <label>Monto:</label>
                            <input type="text" class="form-control" name="monto" onchange="valMon()" id="monto" required readonly >
                          </div>
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Tipo:</label>
                            <select class="form-control" name="tipo" id="tipo" required="">
                              <option hidden></option>
                              <option value='don'>Pago</option>
                              <option value='rec'>Compra</option>
                            </select>
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Fecha:</label>
                            <input type="text" class="form-control" name="fecha" id="fecha" required value="<?php date_default_timezone_set("Europe/Madrid"); echo date('Y/m/d h:i:sa'); ?>" readonly>
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Notas:</label>
                            <input type="text" class="form-control" name="notas" id="notas">
                          </div>
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Saldo:</label>
                            <input type="text" class="form-control" name="saldo" id="saldo">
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

<script type="text/javascript" src="scripts/egresos.js"></script>

<body onkeypress="return pulsar(event)">
<script>
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>
<script type="text/javascript">
  function valMon(){
    mon=parseInt(document.getElementById("monto").value);
    monC=parseInt(document.getElementById("saldo").value);
    if (mon>monC) {
      document.getElementById("monto").value="";
    }
  }
</script>

<script type="text/javascript">  
  $(document).ready(function(){
    $("#id_orden").change(function(e) {
      document.getElementById("saldo").value=0;
      $.getJSON("logica/salOrd.php",{_idOrd : $("#id_orden").val() },function(saldos){
        $.each(saldos,function(i,saldoAnt){
          $("#saldo").val(saldoAnt.saldo);
          if (document.getElementById("saldo").value>0) {
            document.getElementById("monto").removeAttribute('readonly');
          }else{
            document.getElementById("monto").readOnly=true;
          }

        })
      })
    })
  })
</script>
<!--Funciones PAC-->


<?php 
}
ob_end_flush();
?>