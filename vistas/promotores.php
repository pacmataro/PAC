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
if ($_SESSION['promotores']==1)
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
                          <h1 class="box-title"> Promotores <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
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
                          <th>Comisión</th>
                          <th>Utilidad</th>
                          <th>ComisionInt</th>
                          <th>Teléfono</th>
                          <th>Antes Iva</th>
                          <th>Estatus</th>
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>Nombre</th>
                          <th>Comisión</th>
                          <th>Utilidad</th>
                          <th>ComisionInt</th>
                          <th>Teléfono</th>
                          <th>Antes Iva</th>
                          <th>Estatus</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 400px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Nombre:</label>
                          <input type="hidden" name="id_promotor" id="id_promotor">
                          <input type="text" class="form-control" name="nombre" id="nombre" maxlength="50" placeholder="Nombre" required="">
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Comisión:</label>
                          <input type="text" class="form-control" name="comision" id="comision" maxlength="256" placeholder="comision"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Utilidad:</label>
                          <input type="text" class="form-control" name="cutilidad" id="cutilidad" maxlength="256" placeholder="Utilidad"><!--sustituir campo-->
                        </div><div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>ComisionInt:</label>
                          <input type="text" class="form-control" name="comisionint" id="comisionint" maxlength="256" placeholder="ComisionInt"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Teléfono:</label>
                          <input type="text" class="form-control" name="telefono" id="telefono" maxlength="256" placeholder="Teléfono"><!--sustituir campo-->
                        </div>
                         <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Antesiva:</label>
                          <input type="checkbox" name="antesiva" value="1"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i></button> 

                          <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i>
                          </button> 
                        </div>                          
                      </form>
                      
                        
                      </script>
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
<script type="text/javascript" src="scripts/promotores.js"></script>
<body onkeypress="return pulsar(event)">
<script type="text/javascript">
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>

<?php
}
ob_end_flush()
?>



