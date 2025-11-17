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
if ($_SESSION['conteo']==1)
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
                          <h1 class="box-title"> Conteo <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- centro -->
                    <div class="panel-body table-responsive" id="listadoregistros">
                      <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                        <thead>
                          <th>Opciones</th>
                          <th>1000</th>
                          <th>500</th>
                          <th>200</th>
                          <th>100</th>
                          <th>50</th>
                          <th>20</th>
                          <th>Total</th>
                          <th>Fecha</th>
                          <th>Estatus</th>
                          
                        </thead>
                        <tbody>
                          
                        </tbody>
                        <tfoot>
                          <th>Opciones</th>
                          <th>1000</th>
                          <th>500</th>
                          <th>200</th>
                          <th>100</th>
                          <th>50</th>
                          <th>20</th>
                          <th>Total</th>
                          <th>Fecha</th>
                          <th>Estatus</th>
                        </tfoot>
                      </table> 
                    </div>

                    <div class="panel-body" style="height: 400px;" id="formularioregistros">
                      <form name="formulario" id="formulario" method="POST">
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>1000:</label>
                          <input type="hidden" name="id_conteo" id="id_conteo">
                          <input onblur=addTotals() type="text" class="form-control" name="_1000" id="_1000" maxlength="50" placeholder="1000" required="" onkeypress="return numeros(event)">
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>500:</label>
                          <input onblur=addTotals() type="text" class="form-control" name="_500" id="_500" maxlength="256" placeholder="500" onkeypress="return numeros(event)"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>200:</label>
                          <input onblur=addTotals() type="text" class="form-control" name="_200" id="_200" maxlength="256" placeholder="200" onkeypress="return numeros(event)"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>100:</label>
                          <input onblur=addTotals() type="text" class="form-control" name="_100" id="_100" maxlength="256" placeholder="100" onkeypress="return numeros(event)"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>50:</label>
                          <input onblur=addTotals() type="text" class="form-control" name="_50" id="_50" maxlength="256" placeholder="50" onkeypress="return numeros(event)"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>20:</label>
                          <input onblur=addTotals() type="text" class="form-control" name="_20" id="_20" maxlength="256" placeholder="20" onkeypress="return numeros(event)"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Total:</label>
                          <input onblur=addTotals() readonly type="text" class="form-control" name="total" id="total" maxlength="256"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-log-3 col-md-3 col-sm-3 col-xs-12">
                          <label>Fecha:</label>
                          <input readonly type="text" class="form-control" name="fecha" id="fecha"><!--sustituir campo-->
                        </div>
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i></button> 

                          <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i>
                          </button> 
                        </div>                          
                      </form>
                      <script language="javascript"> 
                        function addTotals() { 
                          with (document.forms["formulario"])
                          {
                            var totalResult = (Number( _1000.value )*1000) + (Number( _500.value )*500) + (Number( _200.value )*200) + (Number( _100.value )*100) + (Number( _50.value )*50) + (Number( _20.value )*20); 
                            total.value = roundTo( totalResult, 0 ); 
                          }
                        } 


                        function roundTo(num,pow){ 
                          if( isNaN( num ) )
                          { 
                            num = 0; 
                          } 

                          num *= Math.pow(10,pow); 
                          num = (Math.round(num)/Math.pow(10,pow))+ "" ; 
                          if(num.indexOf(".") == -1) 
                            num += "." ; 
                          while(num.length - num.indexOf(".") - 1 < pow) 
                            num += "0" ; 

                          return num; 
                        } 

                        function numeros(e){
                        key = e.keyCode || e.which;
                        tecla = String.fromCharCode(key).toLowerCase();
                        letras = " 0123456789";
                        especiales = [8,37,39,46];
 
                        tecla_especial = false
                            for(var i in especiales){
                            if(key == especiales[i]){
                               tecla_especial = true;
                            break;
                               } 
                           }
 
                            if(letras.indexOf(tecla)==-1 && !tecla_especial)
                                return false;
                        }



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
<script type="text/javascript" src="scripts/conteo.js"></script>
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