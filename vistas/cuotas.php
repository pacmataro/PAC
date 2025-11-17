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

if ($_SESSION['cuotas']==1)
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
                          <h1 class="box-title"> Cuotas <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Personal</button> </h1>   <h1 class="box-title"><button class="btn btn-primary" id="btnagregar" data-toggle="modal" data-target="#creaMens"><i class="fa fa-plus-circle"></i> Mensual </button> </h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Opciones</th>
                          <th>#Cuota</th>
                          <th>#Afil</th>
                          <th>NomAfi</th>
                          <th>ApAfi</th>
                          <th>Mes</th>
                          <th>Año</th>
                          <th>Monto</th>
                          <th>Tipo</th>
                          <th>Fec.Pago</th>
                          <th>Estatus</th>
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>#Cuota</th>
                          <th>#Afil</th>
                          <th>NomAfi</th>
                          <th>ApAfi</th>
                          <th>Mes</th>
                          <th>Año</th>
                          <th>Monto</th>
                          <th>Tipo</th>
                          <th>Fec.Pago</th>
                          <th>Estatus</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 450px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h1 class="box-title" style="font-size:17px; text-decoration:underline; text-decoration-color:blue;"> Datos </h1> 
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12" hidden>
                            <input type="text" class="form-control" name="id_cuota" id="id_cuota" readonly>
                          </div>
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <label>Afiliado:</label>
                            <input type="text" class="form-control" name="id_afiliado" id="id_afiliado" required="">
                          </div>
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>nombre:</label>
                            <input type="text" class="form-control" name="nomAfi" id="nomAfi" required="">
                          </div>
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>apellido:</label>
                            <input type="text" class="form-control" name="apAfi" id="apAfi" required="">
                          </div>
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>TipoCuota:</label>
                            <select class="form-control" name="tipoAlta" id="tipoAlta" required="">
                              <option hidden></option>
                              <option value='Cons'>Consulta</option>
                              <option value='Regu'>Regular</option>
                              <option value='Mens'>Mensual</option>
                            </select>
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Mes:</label>
                            <select class="form-control" name="fecAlt" id="fecAlt" required="" >
                              <option hidden></option>
                              <option value='Enero'>Enero</option>
                              <option value='Febrero'>Febrero</option>
                              <option value='Marzo'>Marzo</option>
                              <option value='Abril'>Abril</option>
                              <option value='Mayo'>Mayo</option>
                              <option value='Junio'>Junio</option>
                              <option value='Julio'>Julio</option>
                              <option value='Agosto'>Agosto</option>
                              <option value='Septiembre'>Septiembre</option>
                              <option value='Octubre'>Octubre</option>
                              <option value='Noviembre'>Noviembre</option>
                              <option value='Diciembre'>Diciembre</option>
                            </select>
                          </div>
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                            <label>Año:</label>
                            <input type="text" class="form-control" name="ano" id="ano" required readonly>
                          </div>
                          
                        <div class="form-group col-lg-8 col-md-8 col-sm-8 col-xs-12">
                          <h1 class="box-title" style="font-size:17px; text-decoration:underline; text-decoration-color:blue;"> Cuotas </h1>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Inscripción:</label>
                            <input type="text" class="form-control" name="monIns" id="monIns" onchange="totalPago()" readonly="">
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Mensualidad:</label>
                            <input type="text" class="form-control" name="monMes" id="monMes" onchange="totalPago()" readonly="">
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Consulta:</label>
                            <input type="text" class="form-control" name="monCon" id="monCon" onchange="totalPago()" readonly="">
                          </div>
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                            <label>Total a Pagar:</label>
                            <input type="number" class="form-control" name="monTot" id="monTot" readonly required="">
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
    <!-- Modal -->
<div class="modal fade" id="creaMens" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">×</span>
                    <span class="sr-only">Close</span>
                </button>
                <h4 class="modal-title" id="myModalLabel"><strong>Recaudaciones Mensuales / Generales</strong></h4>
                <p>Recuerda que únicamente se creará cuota a los <strong>afiliados</strong> activos que <strong>no sean estudiantes</strong>.</p>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body col-lg-12 col-sm-12 col-md-12">
                <p class="statusMsg"></p>
                <form role="form">
                    <div class="form-group col-lg-5 col-md-5 col-sm-5 col-xs-4">
                        <label for="mesCuoMen">Mes</label>
                        <?php date_default_timezone_set("Europe/Madrid"); $mes= date('m'); ?>
                        <select type="text" class="form-control" id="mesCuoMen">
                              <option hidden></option>
                              <option value="01" <?=($mes=='01')?'selected':'';?>>Enero</option>
                              <option value="02" <?=($mes=='02')?'selected':'';?>>Febrero</option>
                              <option value="03" <?=($mes=='03')?'selected':'';?>>Marzo</option>
                              <option value="04" <?=($mes=='04')?'selected':'';?>>Abril</option>
                              <option value="05" <?=($mes=='05')?'selected':'';?>>Mayo</option>
                              <option value="06" <?=($mes=='06')?'selected':'';?>>Junio</option>
                              <option value="07" <?=($mes=='07')?'selected':'';?>>Julio</option>
                              <option value="08" <?=($mes=='08')?'selected':'';?>>Agosto</option>
                              <option value="09" <?=($mes=='09')?'selected':'';?>>Septiembre</option>
                              <option value="10" <?=($mes=='10')?'selected':'';?>>Octubre</option>
                              <option value="11" <?=($mes=='11')?'selected':'';?>>Noviembre</option>
                              <option value="12" <?=($mes=='12')?'selected':'';?>>Diciembre</option>
                        </select>
                    </div>
                    <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-4">
                       <label>Año:</label>
                       <input type="text" class="form-control" id="anoCuoMen" value="<?php date_default_timezone_set("Europe/Madrid"); echo date('Y'); ?>">
                    </div>
                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-4">
                       <label>Concepto:</label>
                       <textarea class="form-control" id="conCuoMen" placeholder="Indica brevemente el concepto de la cuota a generar"></textarea>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer Función que carga las cuotas crearCuotasMensuales() -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary submitBtn" onclick="">Generar</button>
            </div>
        </div>
    </div>
</div>
  <!--Fin-Contenido-->



<?php
}
else
{
  require 'noacceso.php';
}
require 'footer.php';
?>

<script type="text/javascript" src="scripts/cuotas.js"></script>

<body onkeypress="return pulsar(event)">
<script>
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>


<script type="text/javascript">
  function totalPago(){
    mI=0;
    mM=0;
    mC=0;
    if ((document.getElementById("monIns").value)>0) {
      mI=parseInt(document.getElementById("monIns").value);
    }
    if ((document.getElementById("monMes").value)>0) {
      mM=parseInt(document.getElementById("monMes").value);
    }
    if ((document.getElementById("monCon").value)>0) {
      mC=parseInt(document.getElementById("monCon").value);
    }
    mT=mI + mM + mC;
    document.getElementById("monTot").value=mT;
  }
</script>

<script type="text/javascript" >
  $(document).ready(function(){
    $("#tipoAlta").change(function(e) {
      if (($("#tipoAlta").val())=="C") {
        document.getElementById("monCon").value=20;
        document.getElementById("monIns").value=0;
        document.getElementById("monMes").value=0;
        totalPago();
      }else if (($("#tipoAlta").val())=="R"){
        document.getElementById("monCon").value=0;
        document.getElementById("monIns").value=20;
        document.getElementById("monMes").value=5;
        totalPago();
      }
    })
  })
</script>

<script type="text/javascript">
  function limpiarb(){
    nomAfi.value="";
    apAfi.value="";
    monIns.value="";
    monCon.value="";
    monMes.value="";
    monTot.value="";
    ano.value="";
    monCon.readOnly = true;
    monIns.readOnly = true;
    monMes.readOnly = true;
  }
</script>

<script type="text/javascript" >
  $(document).ready(function(){
  $("#id_afiliado").change(function(e) {
    limpiarb();
    $.getJSON("logica/verifAfi.php",{_idAfi : $("#id_afiliado").val() },function(vAfi){
      $.each(vAfi,function(i,nAfi){
        $("#nomAfi").val(nAfi.nombre);
        $("#apAfi").val(nAfi.apPat);
      })
        monCon.readOnly = false;
        monIns.readOnly = false;
        monMes.readOnly = false;
        ano.readOnly = false;
/*
      if (nom=0) {
        tipoAlta.readOnly = true;
        fecAlt.readOnly = true;
        ano.readOnly = true;
      }else{
        tipoAlta.readOnly = false;
        fecAlt.readOnly = false;
        ano.readOnly = false;
      }*/
    })
  })

})
</script>



<?php 
}
ob_end_flush();
?>