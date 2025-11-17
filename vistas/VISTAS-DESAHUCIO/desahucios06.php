<?php 
//Activamos el almacenamiento en el buffer
ob_start();
session_start();
 
if (!isset($_SESSION["nombre"])) {
  
  header("Location: login.html");

} else {

  require 'header.php';

  require_once "../config/global.php";

  $conexion = @new mysqli(DB_HOST, DB_USERNAME,DB_PASSWORD,DB_NAME);

    //verificamos si hubo un error al conectar, recuerden que pusimos el @ para evitarlo
  
  if ($conexion->connect_error) {

    die('Error de conexión: ' . $conexion->connect_error); //si hay un error termina la aplicación y mostramos el error
  }

  $conexion->close(); //cerramos la conexión

  if ($_SESSION['desahucios']==1) {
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
                        <table id="tbllistado" class="table table-striped table-bordered dt-responsive tablas">
                        <!-- <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover"> -->
                        
                          <thead>
                            <th>Opciones</th>     <!-- // 00 -->
                            <th>#</th>            <!-- // 01 -->
                            <!-- <th>Alta</th> -->
                            <!--  <th>nInt</th> -->     <!-- // 02 -->
                            <th>Afiliado</th>
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Notas</th>
                            <th>Estatus</th>
                            <th>Juzgado</th>
                            <th>Registro</th>      <!-- // 9 -->
                          </thead>
                          <tbody>
                            
                          </tbody>
                          <tfoot>
                            <th>Opciones</th>
                            <th>#</th>
                            <!-- <th>Alta</th> -->
                            <!-- <th>nInt</th> -->
                            <th>Afiliado</th>                          
                            <th>Nombre</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Notas</th>
                            <th>Estatus</th>
                            <th>Juzgado</th>
                            <th>Registro</th>
                          </tfoot>
                        </table> 
                      </div>

                      <div class="panel-body" style="height: 450px;" id="formularioregistros">
                        
                        <form name="formulario" id="formulario" method="POST">


                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                    <!-- inicio izquierda interno -->
                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                      
                              <div class="box box-info">

                                  <h4><i class="fa fa-info-circle" aria-hidden="true"></i> &nbsp; datos internos</h4>
                                </div>

                                <div class="form col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                  <label> &nbsp;&nbsp; No.</label>
                                  <input type="text" class="form-control" style="font-size:13px;" name="id_desahucio" id="id_desahucio" readonly>
                                </div>

                                <div class="form col-lg-6 col-md-6 col-sm-6 col-xs-12" id="indCam">
                                  <label> &nbsp;&nbsp; #</label>
                                  <input type="text" class="form-control" style="font-size:13px;" name="id_afiliado" id="id_afiliado"  readonly >
                                </div>
                              </div>  <!-- fin izquierda interno  -->

                                          <!-- inicio derecha desahucio -->
                                <div class="form-group col-lg-10 col-md-10 col-sm-10 col-xs-12">

                                  <div class="box box-info">
                                    <h4><i class="fa fa-hand-stop-o " aria-hidden="true"></i> &nbsp; Datos desahucio</h4>
                                  </div>

                                  <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>Afiliado</label>
                                    <input type="text" class="form-control" style="font-size:15px;" name="desIdInt" id="desIdInt" required style="width:93px;" readonly>
                                  </div>

                                  <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <label>Nombre</label>
                                    <input type="text" class="form-control text-uppercase" style="font-size:13px;" name="nombreAfi" id="nombreAfi" readonly >
                                  </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Status</label>
                                    <select class="form-control" style="font-size:13px;" name="desStatus" id="desStatus" >
                                      <option value="" hidden=""></option>
                                      <option value="NO">NO</option>
                                      <option value="PROGRAMADO">PROGRAMADO</option>
                                      <option value="EJECUTADO">EJECTUADO</option>
                                      <option value='SUSPENDIDO'>SUSPENDIDO</option>
                                      <option value="REPROGRAMADO">REPROGRAMADO</option>
                                    </select>                              
                                  </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Fecha Desahucio</label>
                                    <input type="date" class="form-control" style="font-size:14px;" name="fecha" id="fecha">
                                  </div>


                                          <!-- otra linea -->
                                  <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>Hora</label>
                                    <!-- <input type="time" class="form-control" name="desHora" id="desHora"  min="08:00:00" max="18:00:00" 
                                    value="" style="width:153px;"> -->
                                    <input type="time" class="form-control" style="font-size:14px;" name="desHora" id="desHora"  min="08:00:00" max="18:00:00" 
                                    value="" >
                                    <small>De 9am a 18pm</small>
                                  </div>

                                  <div class="form-group col-lg-10 col-md-10 col-sm-10 col-xs-12">
                                    <label>Notas</label>
                                    <input type="text" class="form-control text-uppercase" style="font-size:13px;" name="notas" id="notas">
                                  </div>

                                  <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>Demanda</label>
                                    <select class="form-control" style="font-size:13px;" name="desDemanda" id="desDemanda" >
                                      <option value="" hidden=""></option>
                                      <option value="CIVIL">CIVIL</option>
                                      <option value="PENAL">PENAL</option>
                                    </select>                              
                                  </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Juzgado desahucio</label>
                                    <select class="form-control" name="desJuzgado" id="desJuzgado" value="">
                                      <option hidden></option>
                                      <option value='JUZGADO DE 1a INSTANCIA'>JUZGADO 1a INSTANCIA</option>
                                      <option value='JUZGADO DE INSTRUCCIÓN'>JUZGADO DE INSTRUCCIÓN</option>
                                      <option value='JUZGADO VIOLENCIA DE GÉNERO'>JUZGADO VIOLENCIA DE GÉNERO</option>
                                      <option value='JUZGADO DE LO PENAL'>JUZGADO DE LO PENAL</option>
                                      <option value='JUZGADO DE LO SOCIAL'>JUZGADO DE LO SOCIAL</option>
                                      <option value='JUZGADO DE LO CONTEN./ADMIN.'>JUZGADO DE LO CONTEN./ADMIN.</option>
                                      <option value='JUZGADO DE MENORES'>JUZGADO DE MENORES</option>
                                    </select>
                                  </div>

<!--                                   <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>No. juzgado</label>
                                    <select class="form-control" name="desNumJuzgado" id="desNumJuzgado" value="">
                                      <option hidden></option>
                                      <option value='núm. 1'>núm. 1</option>
                                      <option value='núm. 2'>núm. 2</option>
                                      <option value='núm. 3'>núm. 3</option>
                                      <option value='núm. 4'>núm. 4</option>
                                      <option value='núm. 5'>núm. 5</option>
                                      <option value='núm. 6'>núm. 6</option>
                                      <option value='núm. 7'>núm. 7</option>
                                      <option value='núm. 8'>núm. 8</option>
                                      <option value='núm. 9'>núm. 9</option>
                                      <option value='núm. 10'>núm. 10</option>
                                    </select>
                                  </div> -->

                                  <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>No. juzgado</label>
                                    <input type="number" class="form-control" name="desNumJuzgado" id="desNumJuzgado" value="0" min="1" max="51" placeholder="" autocomplete="nope" required>
                                    <small id="numeroJuzgado" class="form-text text-muted"> &nbsp; Número de juzgado</small>
                                  </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Población juzgado</label>
                                    <select class="form-control" name="desPobJuzgado" id="desPobJuzgado" value="">
                                      <option hidden></option>
                                      <option value='MATARÓ'>MATARÓ</option>
                                      <option value='ARENYS DE MAR'>ARENYS DE MAR</option>
                                      <option value='BARCELONA'>BARCELONA</option>
                                      <option value='BARCELONA'>SANTA COLOMA DE GRAMENET</option>
                                    </select>
                                  </div>


                                </div>  <!-- fin derecha desahucio -->

                                <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  <hr>
                                </div>
                                

                                <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                  <button class="btn btn-primary btn-lg" type="submit" id="btnGuardar">
                                        <i class="fa fa-save">  &nbsp Guardar</i></button> 
                                  <button class="btn btn-danger btn-lg" onclick="cancelarform()" type="button">
                                        <i class="fa fa-arrow-circle-left"> &nbsp Cancelar</i>
                                  </button> 
                                </div>   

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
  } else {
      require 'noacceso.php';
    } 


    require 'footer.php';
  ?>

    <script type="text/javascript" src="scripts/desahucios.js">
    </script>

    <body onkeypress="return pulsar(event)">

    <script>

      function pulsar(e) {
        tecla = (document.all)?e.keyCode :e.which;
        return (tecla!=13); 
      }

    </script>




      <!--Funciones PAC-->

      <!--Busco nombre de Afiliado para DESAHUCIO -->

  <!-- <script type="text/javascript" >
    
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

  </script> -->

  <!-- Nueva buscqueda nombre de Afiliado para DESAHUCIO -->

  <!-- desIdInt -->

  <script type="text/javascript" >
    
    $(document).ready(function() {
      
      $("#desIdInt").change(function(e) {

            limpiarc();

            $.getJSON("logica/verifAfi.php", {

                _idAfi : $("#desIdInt").val() 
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