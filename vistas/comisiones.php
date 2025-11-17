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
if ($_SESSION['egresos']==1)
{
  require_once "../modelos/Consultas.php";
  $consulta = new Consultas();
  $rsptas= $consulta->totalsamirsaldohoy();
  $regs=$rsptas->fetch_object();
  $totals=$regs->total_samirsaldo;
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
                          <h1 class="box-title"> Comisiones <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button>
                          <div class="inner">
                           <strong>$<?php echo number_format($totals,2); ?></strong>
                           <p style="font-size:14px;">Saldo</p>
                          </div>
                            <!-- <a target="_blank" href="../reportes/rptegresost.php"><button class="btn btn-info">Reporte</button></a>--></h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Método</th>
                          <th>Monto</th>
                          <th>Transacción</th>
                          <th>Fecha</th>
                          <th>CargoAbono</th>
                          <th>Condición</th>
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Método</th>
                          <th>Monto</th>
                          <th>Transacción</th>
                          <th>Fecha</th>
                          <th>CargoAbono</th>
                          <th>Condición</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 400px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Método:</label>
                          <select class="form-control" name="metodo" id="metodo"> 
                            <option value="efectivo">Efectivo</option>
                            <option value="transferencia">Transferencia</option>
                          </select>
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>MontoCobrado:</label>
                          <input type="text" class="form-control" name="monto" id="monto" placeholder="Recibido" required>
                        </div>
                        <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Fecha:</label>
                          <input type="text" class="form-control" name="fecha" id="fecha" value="<?php date_default_timezone_set("America/Mexico_City"); echo date('Y/m/d h:i:sa'); ?>" readonly>
                        </div>
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <button class="btn btn-primary" type="submit" id="btnGuardar">Guardar</button>  
                          <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i>
                          </button> 
                        </div>      
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>SaldoNuevo:</label>
                          <input readonly type="text" class="form-control" name="saldoNbComisiones" id="saldoNbComisiones">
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
<script type="text/javascript" src="scripts/comisiones.js"></script>
<body onkeypress="return pulsar(event)">
<script>
function pulsar(e) {
    tecla=(document.all) ? e.keyCode : e.which;
  if(tecla==13) return false;
}
</script>

<script type="text/javascript">  
  $(document).ready(function(){
    $("#monto").change(function(e) {
      $.getJSON("logica/cargoSaldoSamir.php",{_cargoSamir : $("#monto").val() },function(saldos){
        $.each(saldos,function(i,saldoAnt){
          $("#saldoNbComisiones").val(saldoAnt.saldo);
        })
      })
    })
  })
</script>

<?php 
}
ob_end_flush();
?>
