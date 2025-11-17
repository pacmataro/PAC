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

$sql="SELECT * from clientes";
$result = $conexion->query($sql); //usamos la conexion para dar un resultado a la variable

if ($result->num_rows > 0) //si la variable tiene al menos 1 fila entonces seguimos con el codigo
{
    $combobit="";
    while ($row = $result->fetch_array(MYSQLI_ASSOC)) 
    {
        $combobit .=" <option value='".$row['id_cliente']."'>".$row['nombre']."</option>"; //concatenamos el los options para luego ser insertado en el HTML
    }
}
else
{
    echo "No hubo resultados";
}
$conexion->close(); //cerramos la conexión

if ($_SESSION['rsociales']==1)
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
                          <h1 class="box-title"> RazonesSociales <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Opciones</th>
                          <th>Nombre</th>
                          <th>RFC</th>
                          <th>Correo</th>
                          <th>Cliente</th>
                          <th>Promotor</th>
                          <th>NComercial</th>
                          <th>Estatus</th>
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>Nombre</th>
                          <th>RFC</th>
                          <th>Correo</th>
                          <th>Cliente</th>
                          <th>Promotor</th>
                          <th>NComercial</th>
                          <th>Estatus</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 400px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Nombre:</label>
                          <input type="hidden" name="id_rsocial" id="id_rsocial">
                          <input type="text" class="form-control" name="nombre" id="nombre" maxlength="50" placeholder="Nombre" required="">
                        </div>
                        <div class="form-group col-log-2 col-md-2 col-sm-2 col-xs-12">
                          <label>RFC:</label>
                          <input type="text" class="form-control" name="rfc" id="rfc" minlength="12" maxlength="13" placeholder="RFC"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Correo:</label>
                          <input type="text" class="form-control" name="email" id="email" maxlength="256" placeholder="email"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-2 col-md-2 col-sm-2 col-xs-12">
                          <label>Id_Cliente:</label>
                          <select id="id_cliente" name="id_cliente" class="form-control">
                          <?php echo $combobit; ?>
                          </select>
                        </div>
                        <div class="form-group col-log-2 col-md-2 col-sm-2 col-xs-12">
                          <label>NComercial:</label>
                          <input type="text" class="form-control" name="ncomercial" id="ncomercial" maxlength="256"><!--sustituir campo-->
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
<script type="text/javascript" src="scripts/rsociales.js"></script>
<body onkeypress="return pulsar(event)">
<script type="text/javascript">
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>

<?php 
}
ob_end_flush();
?>