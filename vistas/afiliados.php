<?php 


//Activamos el almacenamiento en el buffer
ob_start();
session_start();


if (!isset($_SESSION["nombre"])) {
  
  header("Location: login.html");
}
else {
require 'header.php';
require_once "../config/global.php";

$conexion = @new mysqli(DB_HOST, DB_USERNAME,DB_PASSWORD,DB_NAME);

    //verificamos si hubo un error al conectar, recuerden que pusimos el @ para evitarlo
  if ($conexion->connect_error) {
      die('Error de conexión: ' . $conexion->connect_error); //si hay un error termina la aplicación y mostramos el error
  }

$conexion->close(); //cerramos la conexión

if ($_SESSION['afiliados']==1) {
?>

<!-- <link rel="stylesheet" type="text/css" href="https://code.jquery.com/jquery-3.5.1.js">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.1.7/css/fixedHeader.dataTables.min.css"> -->


        <!--Contenido-->

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">   <!-- ok 1-->

  <section class="content-header">  <!-- ok -->
    <h1> &nbsp; Administración de afiliados 
      <!-- <small id='btnAltas'> - Altas</small>
      <small id='btnBajas'> - Bajas </small>
      <small id='btnCambios'> - Cambios</small> -->
    </h1>
    
    <ol class="breadcrumb">
      <li><a href="escritorio.php"><i class="fa fa-dashboard"></i> Escritorio</a></li>
      <li class="active">Afiliados</li>
    </ol>
  </section>    <!-- fin cabecera y breadcrumb  -->



      <!-- Main content -->
  <section class="content">   <!-- ok 2-->

    <div class="box">         <!-- ok 3 -->

              <!-- Cabecera del BOX 001 -->
      <div class="box-header with-border">
        <!-- <h3 class="box-title">&nbsp&nbsp&nbsp&nbsp Acciones con Afiliados &nbsp  -->

        <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)">
          <i class="fa fa-plus-circle"></i> &nbsp Agregar afiliado
        </button> 
          
          <!-- ojo para borrar es solo de prueba -->
        <!-- <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarAfiliado">
          <i class="fa fa-plus-circle"></i> &nbsp Agregar afiliado
        </button> -->
          
          <!-- boton imprimir cuando esta editando afiliado-->
        <button class="btn btn-info" id="btnImprimirAfiliado" onclick="imprimir1Afiliado()" type="button">
          <i class="fa fa-print"></i> &nbsp Imprimir 
        </button>

        <button class="btn btn-danger" id="btnCanSup" onclick="cancelarform()" type="button">
          <i class="fa fa-arrow-circle-left"></i> &nbsp Cancelar 
        </button>

        <!-- </h3> -->
        <!-- <div class="box-tools pull-right"></div> -->     <!-- NO SE PARA QUE -->
      </div> <!-- box-header with-border -->

            

                <!-- CENTRO DE LA TABLA 002 -->

          <div class="box-body">    

                  <!-- centro -->
              <div class="panel-body table-responsive" id="listadoregistros">
                
                <!-- <table id="tbllistado" class="table table-bordered table-striped table-condensed table-hover"> -->
                <table id="tbllistado" class="display compact table table-bordered table-striped dt-responsive order-column tablas">
                  <thead>
                   <tr>
                      <th>Opcion</th>   <!-- 1 -->
                      <th>Acu.</th>     <!-- 2 -->
                      <th>No.</th>  <!-- 3 -->
                      <th>Nombre</th>     <!-- 4 -->
                      <th>Ap.Pat</th>     <!-- 5 por ahora no lo enseño -->  
                      <th>Ap.Mat</th>     <!-- 6 por ahora no lo enseño -->
                      <th>Tipo</th>       <!-- 7 -->
                      <th>Identif</th>    <!-- 8 -->
                      <th>#Identif</th>   <!-- 9 -->
                      <th>Est.</th> <!-- 10 -->
                      <th>Teléfonos</th>      <!-- 11 -->
                      <th>Email</th>       <!-- 12 -->
                      <th>Saldo</th>      <!-- 13 -->
                      <th>Calle</th>      <!-- 14 -->
                      <th>Esc</th>        <!-- 16 -->
                      <th>Piso</th>       <!-- 17 -->
                      <th>Pta</th>        <!-- 18 -->
                      <th>Pob</th>        <!-- 19 -->
                      <th>CPost</th>      <!-- 20 -->
                      <th>Banco</th>      <!-- 21 -->
                      <th>Estatus</th>    <!-- 22 -->
                    </tr>
                  </thead>
                  
                  <tbody>
                  </tbody>
                  <tfoot> 
                     <tr>
                       <th>Opcion</th>
                       <th>Acu.</th>
                       <th>No.</th>
                       <th>Nombre</th>
                        <th>Ap.Pat</th>
                        <th>Ap.Mat</th>
                        <th>Tipo</th>
                        <th>Identif</th>
                        <th>#Identif</th>
                        <th>Est.</th>
                        <th>Teléfonos</th>
                        <th>Email</th>
                        <th>Saldo</th>
                        <th>Calle / piso-puerta</th>
                        <th>Esc</th>
                        <th>Piso</th>
                        <th>Pta</th>
                        <th>Pob</th>
                        <th>CPost</th>
                        <th>Banco</th>
                        <th>Estatus</th>
                      </tr>
                    </tfoot>
                </table> 
              </div> <!-- panel-body table-responsive -->

                    <!-- FORMULARIO REGISTRO -->
            
              <!-- <div class="panel-body" style="height: 450px;" id="formularioregistros"> -->
              <div class="panel-body" id="formularioregistros">

                <form name="formulario" id="formulario" method="POST" enctype="multipart/form-data">

                  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                        <div class="box box-info">
                          <h4><i class="box-title fa fa-address-card-o" aria-hidden="true"></i> &nbsp; Datos Personales</h4>
                        </div>

                            <!-- Datos Personales -->
                            <!--  <h1 class="box-title" style="font-size:17px; text-decoration:underline; text-decoration-color:blue;"> Datos Personales </h1>  -->

                            <!-- No. Automático Afilizado                   -->                          
                          <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12" hidden>
                            <input type="text" class="form-control" name="id_afiliado" id="id_afiliado">
                          </div>




                            <!-- div 001 -->
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">    



                            <!-- 1A LINEA -->
                          <!-- <div class="container-fluid"> -->

                            <!-- No. Afiliado manual -->                          
                            
                            <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-1">
                              <label>#Afiliado</label>
                              <input type="text" class="form-control" name="idInt" id="idInt" required>
                            </div>

                            <!-- Tipo de Alta -->                          

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Tipo alta</label>
                              <small>&nbsp; *</small>
                              <select class="form-control" name="tipoAlta" id="tipoAlta" required>
                                <option hidden></option>
                                <option value='C'>CONSULTA</option>
                                <option value='R'>REGULAR</option>
                              </select>
                            </div>

                            <!-- Fecha Alta automático -->  

                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-3">
                              <label>Fecha alta</label>
                              <input type="text" class="form-control" name="fecAlt" id="fecAlt" required 
                                      value="<?php date_default_timezone_set('Europe/Madrid');
                                        echo date("Y-m-d"); ?>" readonly autocomplete="nope" >
                            </div>

                            <!-- Miembro Desde -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Miembro desde</label>
                              <small>&nbsp; *</small>
                              <input type="date" class="form-control" name="mieDes" id="mieDes" required>
                            </div>
                    
                                  <!-- IDENTIFICADOR -->

                              <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                <label>Identificador </label>
                                <small>&nbsp; *</small>
                                  <select class="form-control" name="afiId" id="afiId" value="DNI" required>
                                    <option hidden></option>
                                    <option value="DNI" selected>DNI</option>
                                    <option value="NIE">NIE</option>
                                    <option value="PASAPORTE">PASAPORTE</option>
                                    <option value="P.RESIDENCIA">P.RESIDENCIA</option>
                                    <option value="NIF">NIF</option>
                                    <option value="NO TIENE NADA">NO TIENE NADA</option>
                                    <!--              <option value="nif">nif</option>
                                    <option value="nie">nie</option>
                                    <option value="pasaporte">pasaporte</option> -->
                                  </select>
                              </div>

                                    <!-- NÚMERO DE IDENTIFICADOR -->

                              <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                <label>Núm. identicación </label>
                                <small>&nbsp; *</small>
                                <input type="text" class="form-control text-uppercase" name="numId" id="numId" value="0" maxlength="15" required placeholder="" autocomplete="nope" >
                              </div>

                          <!-- </div> --> <!-- fin del container  FIN DE LA 1 LINEA-->

                        </div>  <!-- FIN DE LA 1 LINEA -->



                        <div class="container-fluid">
                          
                              <!-- Nombre -->

                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-3">
                            <label>Nombre</label>
                            <small>&nbsp; *</small>
                            <input type="text" class="form-control text-uppercase" name="afiNom" id="afiNom" maxlength="50" placeholder="Nombre Afiliado" required autocomplete="nope">
                          </div>
                                
                          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-3">
                            <label>1r apellido</label>
                            <small>&nbsp; *</small>
                            <input type="text" class="form-control text-uppercase" name="apPat" id="apPat" maxlength="50" placeholder="Primer Apellido" required>
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>2o apellido</label>
                            <input type="text" class="form-control text-uppercase" name="apMat" id="apMat" maxlength="45" placeholder="Segundo Apellido">
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                            <label>País - Nación</label>
                            <small>&nbsp; *</small>
                            <select class="form-control text-uppercase" name="afiPais" id="afiPais" value="" autocomplete="nope" placeholder="NOMBRE PAÍS">
                            </select>
                            <!-- <input type="text" class="form-control text-uppercase" name="afiNacion" id="afiNacion" value="..." maxlength="45" autocomplete="nope" placeholder="NOMBRE PAÍS"> -->
                            <small id="afiNacionalidad" class="form-text text-muted"> &nbsp; País de origen.</small>
                          </div>

                              <!-- SEXO -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Sexo </label>
                              <small>&nbsp; *</small>
                              <select class="form-control" name="sex" id="sex" value="FEMENINO" required>
                                <option hidden></option>
                                <option value='FEMENINO'>FEMENINO</option>
                                <option value='MASCULINO'>MASCULINO</option>
                                <!-- <option value='f'>femenino</option>
                                <option value='m'>masculino</option>
                                <option value='F'>femenino</option>
                                <option value='M'>masculino</option> -->
                              </select>
                            </div>

                        </div> <!-- fin 2 linea  -->


                          <!-- 3 linea -->
                        <div class="container-fluid">   

                              <!-- EMPADRONADO -->

                            <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-1">
                              <label>Padrón </label>
                              <small>&nbsp; *</small>
                              <select class="form-control" name="emp" id="emp" value="SI" required style="font-size:13px;">
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO'>NO</option>
                                <!-- <option value='si'>si</option>
                                <option value='no'>no</option> -->
                              </select>
                            </div>

                                <!-- CIRCULO FAMILIAR -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Circulo familiar </label>
                              <small>&nbsp; *</small>
                            <!-- <input type="text" class="form-control" name="cirFam" id="cirFam" value="1" maxlength="50" placeholder="#Personas" autocomplete="nope" > -->
                              <input type="number" class="form-control" name="cirFam" id="cirFam" value="1" min="1" min="50" placeholder="#Personas" autocomplete="nope" required>
                              <small id="circulofam" class="form-text text-muted"> &nbsp; Familiares en la vivienda</small>
                            </div>

                                <!-- ESTUDIANTE -->

                            <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-1">
                              <label>Estudia </label>
                              <small> *</small>
                              <select class="form-control" name="afiEst" id="afiEst" value="" style="font-size:13px;" required>
                                <option hidden>'NO SE'</option>
                                <option value='SI'>SI</option>
                                <option value='NO'>NO</option>
                                <!-- <option value='si'>si</option>
                                <option value='no'>no</option> -->
                              </select>
                            </div>


                              <!-- ESTADO CIVIL -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Estado civil </label>
                              <small>&nbsp; *</small>
                              <select class="form-control" name="eCiv" id="eCiv" value="CASADO/A" required>
                                <option hidden></option>
                                <option value='SOLTERO/A'>SOLTERO/A</option>
                                <option value='PAREJA HECHO'>PAREJA DE HECHO</option>
                                <option value='CASADO/A'>CASADO/A</option>
                                <option value='DIVORCIADO/A'>DIVORCIADO/A</option>
                                <option value='VIUDO/A'>VIUDO/A</option>
                               <!--  <option value='sol'>soltero/a</option>
                                <option value='par'>pareja</option>
                                <option value='cas'>casado/a</option>
                                <option value='div'>divorciado/a</option>
                                <option value='viu'>viudo/a</option> -->
                              </select>
                            </div>




                              <!-- ESCOLARIDAD -->

                            <div class="form-group col-lg-2col-md-2 col-sm-2 col-xs-12">
                              <label>Escolaridad </label>
                              <small>&nbsp; *</small>
                              <select class="form-control" name="afiEsc" id="afiEsc" value="NULA" required>
                                <option hidden></option>
                                <option value='NULA'>NULA</option>
                                <option value='PRIMARIA'>PRIMARIA 6-12</option>
                                <option value='SECUNDARIA'>SECUNDARIA(ESO) 12-16</option>
                                <option value='BACHILLER'>BACHILLER 16-18</option>
                                <option value='GR.BASICO'>FP1 GRADO BÁSICO</option>
                                <option value='GR.MEDIO'>FP2 GRADO MEDIO</option>
                                <option value='GR.SUPERIOR'>FP3 GRADO SUPERIOR</option>
                                <option value='UNIVERSIDAD'>UNIVERSIDAD</option>
                                <option value='POSTGRADO'>POSTGRADO</option>
                                <option value='MASTER'>MASTER</option>
                                <option value='DOCTOR'>DOCTORADO</option>
                                <!-- <option value='pri'>primaria</option>
                                <option value='bac'>bachillerato</option>
                                <option value='uni'>universidad</option> -->
                              </select>
                            </div>

                                <!-- TELÉFONO 1 -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Teléfono / Móvil (1) </label><small> *</small>
                              <input type="text" class="form-control" name="afiTel" id="afiTel" value="" maxlength="15" placeholder="" autocomplete="nope" required>
                              <small id="teléfono1" class="form-text text-muted"> &nbsp; Teléfono fijo o móvil, sin espacios.</small>
                            </div>

                                  <!-- TELÉFONO 2 MÓVIL  -->

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-2">
                              <label>Teléfono / Móvil (2)</label>
                              <input type="text" class="form-control" name="afiCel" id="afiCel" value="" maxlength="15" placeholder="" autocomplete="nope">
                            </div>
                            
                        </div> <!-- fin 3 LINEA -->           

                            <!-- 4 LINEA -->          
                        <div class="container-fluid">

                            <!-- EMAIL -->

                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-3">
                              <label>Correo electrónico / Email</label>
                              <!-- <input type="text" class="form-control text-uppercase" name="afiMai" id="afiMai" placeholder="email@dominio.com"> -->
                              <input type="email" class="form-control text-uppercase" name="afiMai" id="afiMai" value="" autocomplete="nope" placeholder="email@dominio.com">
                              <small id="emailHelp" class="form-text text-muted"> &nbsp; El formato es: email@dominio.com</small>
                            </div>

                              <!-- PROFESIONES -->

                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-3">
                              <label>Profesión</label>
                              <input type="text" class="form-control text-uppercase" name="afiProfesion" id="afiProfesion" value="" autocomplete="nope" placeholder="ZAPATERO, PALETA, MODISTA, CUIDADORA...">
                              <small id="proflHelp" class="form-text text-muted"> &nbsp; Trabajos que puede realizar.</small>
                            </div>

                              <!-- OBSERVACIONES PERSONALES -->

                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <label>Objetivos</label>
                              <input type="text" class="form-control text-uppercase" name="afiObjetivo" id="afiObjetivo" value="NINGUNA" maxlength="125" autocomplete="nope" placeholder="Notas varias">
                              <small id="observaHelp" class="form-text text-muted"> &nbsp; Notas varias, sobre el afiliado/a.</small>
                            </div>

                        </div> <!-- fin 4 LINEA -->

                          <!--         </div>  fin container Datos Personales -->

                            <!-- Extranjeria-->

                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                  
                          <div class="box box-info">
                            <h4><i class="fa fa-user-circle-o" aria-hidden="true"></i> &nbsp; Extranjeria</h4>
                          </div>

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Situación</label><small> *</small>
                            <select class="form-control" name="extSit" id="extSit" value="" style="font-family: Arial; font-size: 9pt" required>
                              <option hidden></option>
                              <option value='EN ORDEN'>EN ORDEN</option>
                              <option value='INDOCUMENTADO/A'>INDOCUMENTADO/A</option>
                              <option value='ARRAIGO SOCIAL'>ARRAIGO SOCIAL</option>
                              <option value='ARRAIGO FAMILIAR'>ARRAIGO FAMILIAR</option>
                              <option value='ARRAIGO LABORAL'>ARRAIGO LABORAL</option>
                              <option value='VISADO ESTUDIANTE'>VISADO ESTUDIANTE</option>
                              <!--  <option value='ord'>orden</option>
                              <option value='ind'>indocumentado</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12" id="indCam">
                            <label>Indocumen. situación</label>
                              <select class="form-control" name="indSit" id="indSit" value="" disabled>
                                <option hidden></option>
                                <option value='PERDIDA'>PERDIDA</option>
                                <option value='NO TRAMITADA'>NO TRAMITADA</option>
                                <option value='EN TRAMITE'>EN TRAMITE</option>
                                <option value='TRAMITADA'>TRAMITADA</option>
                                <!-- <option value='indNot'>no tramitada</option>
                                <option value='indPer'>perdida</option> -->
                              </select>
                          </div>
                        </div>  <!-- fin extranjeria -->

                                      <!-- cuotas -->
                            <div class="form-group col-lg-8 col-md-8 col-sm-8 col-xs-12">

                              <div class="box box-info">
                                <h4><i class="fa fa-money" aria-hidden="true"></i> &nbsp; Cuotas</h4>
                              </div>

                              <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Inscripción</label>
                                <input type="text" class="form-control" name="monIns" id="monIns" onchange="totalPago()">
                              </div>

                              <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Primer mes</label>
                                <input type="text" class="form-control" name="monMes" id="monMes" onchange="totalPago()">
                              </div>

                              <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Consulta</label>
                                <input type="text" class="form-control" name="monCon" id="monCon" onchange="totalPago()">
                              </div>

                              <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Total a Pagar</label>
                                <input type="text" class="form-control" name="monTot" id="monTot" readonly>
                              </div>

                            </div>  <!-- FIN CUOTAS -->


                                <!-- VIVIENDA -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box box-info">
                              <h4><i class="fa fa-home" aria-hidden="true"></i> &nbsp; Vivienda</h4>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Calle</label>
                              <input type="text" class="form-control text-uppercase" name="cal" id="cal">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Número </label>
                              <input type="text" class="form-control text-uppercase" name="esc" id="esc">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Piso</label>
                              <input type="text" class="form-control text-uppercase" name="pis" id="pis">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Puerta</label>
                              <input type="text" class="form-control text-uppercase" name="pta" id="pta">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Población</label>
                              <!-- <input type="text" class="form-control text-uppercase" name="pob" id="pob"> -->
                              <select class="form-control text-uppercase" name="pob" id="pob" autocomplete="nope" placeholder="MUNICIPIO"></select>                              
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Código postal</label>
                              <input type="text" class="form-control text-uppercase" name="cod" id="cod">
                            </div>

                          </div>  <!-- FIN VIVIENDA 1 -->

                            <!-- condiciones vivienda -->
                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box-title" style="font-size:15px; color:SlateBlue;">
                              &nbsp;&nbsp; &nbsp; <i class="fa fa-plus-square"></i>&nbsp; Condiciones de la vivienda 
                            </div>
                            <p></p>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Reside ahí:</label>
                              <select class="form-control" name="vivAct" id="vivAct" value="">
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO'>NO</option>
                                <!-- <option value='si'>si</option>
                                <option value='no'>no</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Condiciones</label>
                              <select class="form-control" name="vivCon" id="vivCon" value="">
                                <option hidden></option>
                                <option value='MALAS'>MALAS</option>
                                <option value='BUENAS'>BUENAS</option>
                                <option value='BUENAS'>REGULAR</option>
                                <!-- <option value='mal'>mal</option>
                                <option value='bue'>buena</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Posesión:</label>
                              <select class="form-control" name="vivPos" id="vivPos" value="">
                                <option hidden></option>
                                <option value='HIPOTECA'>HIPOTECA</option>
                                <option value='ALQUILER'>ALQUILER</option>
                                <option value='PRECARIO'>PRECARIO</option>
                                <option value='OKUPA'>OKUPA</option>
                                <!-- <option value='hip'>hipoteca</option>
                                <option value='alq'>alquiler</option>
                                <option value='pre'>precario</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Apoderado</label>
                              <select class="form-control" name="vivApo" id="vivApo" value="">
                                <option hidden></option>
                                <option value='BANCO'>BANCO</option>
                                <option value='PRIVADO'>PRIVADO</option>
                                <option value='SOCIAL'>SOCIAL</option>
                                <!-- <option value='ban'>banco</option>
                                <option value='pri'>privado</option>
                                <option value='soc'>social</option> -->
                              </select>
                            </div> 

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Descripción banco o apoderado</label>
                              <input type="text" class="form-control text-uppercase" name="vivBan" id="vivBan">
                            </div>

                          </div> <!-- fin condiciones vivienda -->





                              <!-- DESAHUCIO -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box box-info col-lg-6">
                              <h4><i class="fa fa-paper-plane" aria-hidden="true"></i> &nbsp; Desahucio</h4>
                            </div>

                              <!--  <div class="form-group col-lg-1 col-md-1 col-sm-12 col-xs-12">
                              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                              <input type=checkbox  style="width:25px;height:25px;" name="afiDesahucio" id="afiDesahucio" value="0">
                              <div style="font-size:19px;">
                                &nbsp;&nbsp;&nbsp; Activar
                              </div>
                              </div> -->


                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Dictado</label>
                              <select class="form-control" name="des" id="des" value="" autocomplete="nope">
                                <option hidden></option>
                                <option value='NO' selected>NO</option>
                                <option value='PROGRAMADO'>PROGRAMADO</option>
                                <option value='EJECUTADO'>EJECUTADO</option>
                                <option value='ENTREGADO'>ENTREGADO</option>
                                <option value='SUSPENDIDO'>SUSPENDIDO</option>
                                <option value='REPROGRAMADO'>REPROGRAMADO</option>
                                <option value='FIRMA'>FIRMA</option>
                                <!-- <option value='no'>no</option>
                                <option value='prog'>programado</option>
                                <option value='eje'>ejecutado</option>
                                <option value='rep'>reprogramado</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                              <label>Fecha </label>
                              <!-- <input type="date" class="form-control" name="fecDes" id="fecDes" value="" disabled> -->
                              <input type="date" class="form-control" name="fecDes" id="fecDes" value="" disabled>
                              <!-- <small><?php date_default_timezone_set("Europe/Madrid"); echo date('Y/m/d'); ?></small> -->
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Hora</label>
                              <input type="time" class="form-control" name="desHora" id="desHora"  min="09:00:00" max="18:00:00" 
                              value="" disabled>
                              <!-- <small>De 9am a 16pm</small>-->
                            </div>

                            <div class="form-group col-lg-5 col-md-5 col-sm- col-xs-12">
                              <label>Observaciones desahucio</label>
                              <input type="text" class="form-control text-uppercase" name="desNot" id="desNot" 
                                value="" disabled placeholder="DICTAMEN NO. ">
                            </div>
                          

                                  <!-- esta oculto para hacer hueco -->
                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <!-- <label>Observaciones desahucio</label> -->
                              <input type="hidden" class="form-control text-uppercase" name="desOculto" id="desOculto" 
                                value="" disabled placeholder="">
                            </div>


                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Demanda</label>
                              <select class="form-control" style="font-size:13px;" name="desDemanda" id="desDemanda" value="" disabled>
                                <option value="" hidden=""></option>
                                <option value="CIVIL">CIVIL</option>
                                <option value="PENAL">PENAL</option>
                              </select>                              
                            </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Juzgado desahucio</label>
                                    <select class="form-control" name="desJuzgado" id="desJuzgado" value="" disabled>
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

                                  <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                    <label>No. juzgado</label>
                                    <input type="number" class="form-control" name="desNumJuzgado" id="desNumJuzgado" value="0" min="0" max="99" placeholder="" autocomplete="nope" value="" disabled>
                                    <small id="numeroJuzgado" class="form-text text-muted"> &nbsp; Número de juzgado</small>
                                  </div>

                                  <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                    <label>Población juzgado</label>
                                    <select class="form-control" name="desPobJuzgado" id="desPobJuzgado" value="" disabled>
                                      <option hidden></option>
                                      <option value='MATARÓ'>MATARÓ</option>
                                      <option value='ARENYS DE MAR'>ARENYS DE MAR</option>
                                      <option value='BARCELONA'>BARCELONA</option>
                                      <option value='BARCELONA'>SANTA COLOMA DE GRAMENET</option>
                                    </select>
                                  </div>

                          </div>  <!-- fin de desahucio -->



                          
                                  <!-- ABOGADO y Expediente-->
                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                <!--         <div class="box box-info">
                                    <h4><i class="fa fa-graduation-cap" aria-hidden="true"></i> &nbsp; Abogado, juzgado y expediente</h4>
                                </div> -->

                                  <!-- inicio acordeon -->
                            <div class="box-group" id="accordion">
                              
                                  <!-- abogado civil 01 we are adding the .panel class so bootstrap.js collapse plugin detects it -->
                              
                              <div class="panel box box-primary">

                                <div class="box-header with-border">
                                  <h4 class="box-title">
                                    <!--       <i class="fa fa-graduation-cap" aria-hidden="true"> &nbsp; -->
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" style="font-size:19px; color:Black;">
                                    <i class="fa fa-graduation-cap" aria-hidden="true" style="font-size:17px; color:SlateBlue;"></i>
                                     &nbsp; Abogado y juzgado asignado por lo <b>civil</b> &nbsp; &nbsp;
                                    <i class="fa fa-hand-o-down" aria-hidden="true" style="font-size:13px; color:SlateBlue;"></i>
                                    </a>
                                  </h4>
                                </div>

                                <div id="collapseOne" class="panel-collapse collapse">
                                  <div class="box-body">
                                    
                                    <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                      <label>Asignado</label>
                                      <select class="form-control" name="asiAbo" id="asiAbo" value="">
                                        <option hidden></option>
                                        <option value='SI'>SI</option>
                                        <option value='NO' selected>NO</option>
                                        <!-- <option value='si'>si</option>
                                        <option value='no'>no</option> -->
                                      </select>
                                    </div>

                                      <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-13">
                                        <label>Nombre</label>
                                        <input type="text" class="form-control text-uppercase" name="nomAbo" id="nomAbo">
                                      </div>

                                      <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                        <label>Teléfono</label>
                                        <input type="text" class="form-control text-uppercase" name="telAbo" id="telAbo">
                                      </div>

                                      <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <label>Notas civil</label>
                                        <input type="text" class="form-control text-uppercase" name="notAbo" id="notAbo">
                                      </div>

                                      <!-- 2 linea abogado civil -->

                                      <!-- nombre juzgado civil -->
                                      <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Juzgado</label>
                                      <select class="form-control" name="aboJuzgadoCivil" id="aboJuzgadoCivil" value="">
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
                                        <!-- no juzgado civil -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>No. juzgado</label>
                                      <select class="form-control" name="aboNoJuzgadoCivil" id="aboNoJuzgadoCivil" value="">
                                        <option hidden></option>
                                        <option value='1'>JUZGADO núm. 1</option>
                                        <option value='2'>JUZGADO núm. 2</option>
                                        <option value='3'>JUZGADO núm. 3</option>
                                      </select>
                                    </div>
                                          <!-- población juzgado civil -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Población juzgado</label>
                                      <select class="form-control" name="aboPobJuzgadoCivil" id="aboPobJuzgadoCivil" value="">
                                        <option hidden></option>
                                        <option value='1'>MATARÓ</option>
                                        <option value='2'>ARENYS DE MAR</option>
                                        <option value='3'>BARCELONA</option>
                                      </select>
                                    </div>

                                          <!-- No. expediente de civil -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>No. Expediente</label>
                                      <input type="text" class="form-control text-uppercase" name="aboExpJuzgadoCivil" id="aboExpJuzgadoCivil">
                                    </div>

                                      <!-- No. expediente de civil -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Procedimiento civil </label>
                                      <input type="text" class="form-control text-uppercase" name="aboProJuzgadoCivil" id="aboProJuzgadoCivil">
                                    </div>

                                        <!-- fecha expediente de civil -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Fecha civil </label>
                                      <input type="date" class="form-control text-uppercase" name="aboDateJuzgadoCivil" id="aboDateJuzgadoCivil">
                                    </div>


                                  </div> <!-- boxbody -->
                                </div> <!-- collapseOne -->

                              </div> <!--  panel box box-primary fin abogado civil 01 -->



                                    <!-- 02 -->
                              <div class="panel box box-primary">
                                <div class="box-header with-border">
                                  <h4 class="box-title">
                                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" style="font-size:19px; color:Black;">
                                    <i class="fa fa-graduation-cap" aria-hidden="true" style="font-size:17px; color:SlateBlue;"></i>
                                     &nbsp;Abogado y juzgado asignado por lo <b>penal</b> &nbsp; &nbsp;
                                    <i class="fa fa-hand-o-down" aria-hidden="true" style="font-size:15px; color:SlateBlue;"></i>
                                    </a> 
                                  </h4>
                                </div>

                                <div id="collapseTwo" class="panel-collapse collapse">
                                  <div class="box-body">

                                    <div class="form-group col-lg-1 col-md-1 col-sm-1 col-xs-12">
                                      <label>Asignado</label>
                                      <select class="form-control" name="asiAbo" id="asiAbo" value="">
                                        <option hidden></option>
                                        <option value='SI'>SI</option>
                                        <option value='NO' selected>NO</option>
                                        <!-- <option value='si'>si</option>
                                        <option value='no'>no</option> -->
                                      </select>
                                    </div>

                                    <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-13">
                                      <label>Nombre</label>
                                      <input type="text" class="form-control text-uppercase" name="nomAboPenal" id="nomAboPenal">
                                    </div>

                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Teléfono</label>
                                      <input type="text" class="form-control text-uppercase" name="telAboPenal" id="telAboPenal">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                      <label>Notas penal</label>
                                      <input type="text" class="form-control text-uppercase" name="notAboPenal" id="notAboPenal">
                                    </div>

                                      <!-- 2 linea abogado penal -->

                                      <!-- nombre juzgado -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Juzgado</label>
                                      <select class="form-control" name="aboJuzgadoPenal" id="aboJuzgadoPenal" value="">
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
                                        <!-- no juzgado penal -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>No. juzgado</label>
                                      <select class="form-control" name="aboNoJuzgadoPenal" id="aboNoJuzgadoPenal" value="">
                                        <option hidden></option>
                                        <option value='1'>JUZGADO núm. 1</option>
                                        <option value='2'>JUZGADO núm. 2</option>
                                        <option value='3'>JUZGADO núm. 3</option>
                                      </select>
                                    </div>
                                          <!-- población juzgado penal -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Población juzgado</label>
                                      <select class="form-control" name="aboPobJuzgadoPenal" id="aboPobJuzgadoPenal" value="">
                                        <option hidden></option>
                                        <option value='1'>MATARÓ</option>
                                        <option value='2'>ARENYS DE MAR</option>
                                        <option value='3'>BARCELONA</option>
                                      </select>
                                    </div>

                                          <!-- No. expediente de penal -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>No. Expediente</label>
                                      <input type="text" class="form-control text-uppercase" name="aboExpeJuzgadoPenal" id="aboExpeJuzgadoPenal">
                                    </div>

                                      <!-- No. expediente de penal -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Procedimiento penal </label>
                                      <input type="text" class="form-control text-uppercase" name="aboProcJuzgadoPenal" id="aboProcJuzgadoPenal">
                                    </div>

                                    <!-- fecha expediente penal -->
                                    <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                                      <label>Fecha penal</label>
                                      <input type="date" class="form-control text-uppercase" name="aboDateJuzgadoPenal" id="aboDateJuzgadoPenal">
                                    </div>                                    

                                  </div> <!-- box-body 2 -->
                                </div>  <!-- collapseTwo -->
                              </div> <!--  panel box box-primary 02 -->

                            </div>  <!-- fin acordeon -->
                            
                          </div>  <!-- fin abogado y juzgado -->


                                <!-- SERVICIOS SOCIALES 
                                    ================== -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box box-info">
                                <h4><i class="fa fa-users" aria-hidden="true"></i> &nbsp; Servicios sociales</h4>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="asiSer" id="asiSer" value="">
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO' selected>NO</option>
                                <!-- <option value='si'>si</option>
                                <option value='no'>no</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Nombre</label>
                              <input type="text" class="form-control text-uppercase" name="nomSer" id="nomSer">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Teléfono</label>
                              <input type="text" class="form-control text-uppercase" name="telSer" id="telSer">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Notas</label>
                              <input type="text" class="form-control text-uppercase" name="notSer" id="notSer">
                            </div>

                          </div> <!-- fin servicios sociales -->


                              <!-- MESA DE EMERGENCIA
                              ==================  -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          
                            <div class="box box-info">
                              <h4><i class="fa fa-medkit" aria-hidden="true"></i> &nbsp; Mesa de emergencia</h4>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="asiMes" id="asiMes" value="">
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO' selected>NO</option>
                                <!-- <option value='si'>si</option>
                                <option value='no'>no</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Nombre</label>
                              <input type="text" class="form-control text-uppercase" name="nomMes" id="nomMes">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Teléfono</label>
                              <input type="text" class="form-control text-uppercase" name="telMes" id="telMes">
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Notas</label>
                              <input type="text" class="form-control text-uppercase" name="notMes" id="notMes">
                            </div>

                          </div> <!-- Fin mesa de emergencia -->

                                    <!-- PROBLEMAS varios
                                      ================= falta añadir -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box box-info">
                              <h4><i class="fa fa-heartbeat" aria-hidden="true"></i> &nbsp; Problemas varios</h4>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>MalosTratos:</label>
                              <select class="form-control" name="proMal" id="proMal" value="" autocomplete="nope">
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO' selected>NO</option>
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Desempleo:</label>
                              <select class="form-control" name="proDes" id="proDes" value="" >
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO' selected>NO</option>
                              </select>
                            </div>

                            <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                              <label>Incapacidad:</label>
                              <select class="form-control" name="proInc" id="proInc" value="" >
                                <option hidden></option>
                                <option value='SI'>SI</option>
                                <option value='NO' selected>NO</option>
                              </select>
                            </div>  

                          </div>    <!-- fin problemas varios -->


                              <!-- INGRESOS 
                                  ======== -->

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <div class="box box-info">
                              <h4><i class="fa fa-eur" aria-hidden="true"></i> &nbsp; Ingresos</h4>
                            </div>

                            
                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Situación Laboral</label>
                            <select class="form-control" name="labSit" id="labSit" value="">
                              <option hidden></option>
                              <option value='EMPLEADO'>EMPLEADO</option>
                              <option value='AUTÓNOMO'>AUTÓNOMO</option>
                              <option value='PARADO'>PARADO</option>
                              <option value='AMA DE CASA'>AMA DE CASA</option>
                              <option value='NO DECLARADO'>NO DECLARADO</option>
                              <option value='EMPRESARIO'>EMPRESARIO</option>
                              <!-- <option value='emp'>empleado</option>
                              <option value='aut'>autonomo</option>
                              <option value='des'>desempleado</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Ing. Mensual</label>
                            <input type="text" class="form-control" name="ingMen" id="ingMen" onchange="ingAnual()" value=0>
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Cobros</label>
                            <select class="form-control" name="cob" id="cob" onchange="ingAnual()" readonly>
                              <option value='0'>0</option>
                              <option value='12'>12</option>
                              <option value='14'>14</option>
                              <option value='16'>16</option>
                            </select>
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Ing. Anuales</label>
                            <input type="text" class="form-control" name="ingAnu" id="ingAnu" value=0 readonly>
                          </div>

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <label>Ing. Totales</label>
                            <input type="text" class="form-control" name="ingTot" id="ingTot" value=0 readonly>
                          </div>

                        </div> <!-- fin de de ingresos -->




                                      <!-- APOYOS RECIBIDOS  -->
                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                          <div class="box box-info">
                            <h4><i class="fa fa-thumbs-up" aria-hidden="true"></i> &nbsp; Apoyos recibidos</h4>
                          </div>

                            <!-- 1a linea -->
                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">

                                <!-- APOYO HACIENDA FAMILIA NUMEROSA (HACIENDA) -->
                            <h1 class="box box-title" style="font-size:16px;"> &nbsp; Hacienda (familia numerosa)</h1>
                              
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="aphFam" id="aphFam">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="aphFamMon" id="aphFamMon" onchange="monAnu('aphFam',this.value,'aphFamMonA')" value=0>
                            </div>
                              
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>MonAnu</label>
                              <input type="text" class="form-control" name="aphFamMonA" id="aphFamMonA" value=0>
                            </div>
                          </div>


                              <!-- APOYO CARITAS -->

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px;"> &nbsp; Caritas (alimentos)</h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apcAli" id="apcAli" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apcAliMon" id="apcAliMon" onchange="monAnu('apcAli',this.value,'apcAliMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>MonAnu</label>
                              <input type="text" class="form-control" name="apcAliMonA" id="apcAliMonA" value=0>
                            </div>
                                
                          </div> <!-- FIN APOYO CARITAS-->

                              <!-- APOYO MUNICIPAL -->

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px;">Munic.(beca comedor)</h1>

                            <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <label>Otorgado:</label>
                              <select class="form-control" name="apmAli" id="apmAli" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <!-- <option value='no'>no</option>
                                <option value='si'>si</option> -->
                              </select>
                            </div>
                          </div>

                              <!-- APOYO IGLESIA -->

                          <div class="form-group col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px;"> &nbsp; Iglesia (alimentos) </h1>

                            <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apiAli" id="apiAli" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <!-- <option value='no'>no</option>
                                <option value='si'>si</option> -->
                              </select>
                            </div>
                          </div>

                        </div>  <!-- fin apoyos Recibidos hacienda, Caritas Municipio, Iglesia -->

                            <!--  fin primera linea -->

                                  <!-- fin apoyos 1a linea -->


                          <!-- APOYO GENERALITAT  -->

                        <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <!-- APOYO GENERALITAT RENTA GARANTIZADA -->

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (renta garantizada)</h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgRen" id="apgRen" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div> 

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgRenMon" id="apgRenMon" onchange="monAnu('apgRen',this.value,'apgRenMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgRenMonA" id="apgRenMonA" value=0>
                            </div>

                          </div> <!-- FIN RENTA GARANTIZADA -->

                              <!-- APOYO GENERALITAT ALQUILER HIPOTECA -->
                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (alquiler/hipoteca)</h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgAlq" id="apgAlq" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgAlqMon" id="apgAlqMon" onchange="monAnu('apgAlq',this.value,'apgAlqMonA')" value=0>
                            </div>
                            
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgAlqMonA" id="apgAlqMonA" value=0>
                            </div>
                          </div>  <!-- FIN GENERALITAT HIPOTECA -->

                            <!-- APOYO GENERALITAT SUMINISTROS -->

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (suministros) </h1>
                            
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgSum" id="apgSum" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgSumMon" id="apgSumMon" onchange="monAnu('apgSum',this.value,'apgSumMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgSumMonA" id="apgSumMonA" value=0>
                            </div>

                          </div> <!-- FIN GERALITAT SUMINISTROS -->

                                  <!-- fin Generalitat 1 linea -->


                              <!-- APOYO GENERALITAT MINUSVALIA  2 LINEA-->

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (minusvalía) </h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgMin" id="apgMin" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgMinMon" id="apgMinMon" onchange="monAnu('apgMin',this.value,'apgMinMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgMinMonA" id="apgMinMonA" value=0>
                            </div>

                          </div> <!-- FIN MINUSVALIA -->

                              <!-- APOYO GENERALITAT FAMILIA NUMEROSA -->
                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (fam. Numerosa) </h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgFam" id="apgFam" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgFamMon" id="apgFamMon" onchange="monAnu('apgFam',this.value,'apgFamMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgFamMonA" id="apgFamMonA" value=0>
                            </div>
                          </div>  <!-- FIN FAMILIA NUMEROSA -->

                          <!-- APOYO GENERALITAT DEPENDENCIA -->
                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <h1 class="box box-title" style="font-size:16px"> &nbsp; Generalitat (dependencia)</h1>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Otorgado</label>
                              <select class="form-control" name="apgDep" id="apgDep" value="">
                                <option value='NO' selected>NO</option>
                                <option value='SI'>SI</option>
                                <option value='MENSUAL'>MENSUAL</option>
                                <option value='SEMESTRAL'>SEMESTRAL</option>
                                <option value='ANUAL'>ANUAL</option>
                                <!-- <option value='no'>no</option>
                                <option value='men'>mensual</option>
                                <option value='sem'>semestral</option>
                                <option value='anu'>anual</option> -->
                              </select>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Monto</label>
                              <input type="text" class="form-control" name="apgDepMon" id="apgDepMon" onchange="monAnu('apgDep',this.value,'apgDepMonA')" value=0>
                            </div>

                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                              <label>Mon. Anual</label>
                              <input type="text" class="form-control" name="apgDepMonA" id="apgDepMonA" value=0>
                            </div>
                          </div> <!-- fin dependencia -->
                      </div>  <!-- fIN APOYO GENERALITAT -->

                          <!-- </div>  FIN GENERALITAT -->


                                  <!-- INEM AYUDAS -->
                      <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                            <!-- INEM DESEMPLEO -->
                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:16px"> &nbsp; Inem (desempleo)</h1>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apnDes" id="apnDes" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                              <option value='MENSUAL'>MENSUAL</option>
                              <option value='SEMESTRAL'>SEMESTRAL</option>
                              <option value='ANUAL'>ANUAL</option>
                              <!-- <option value='no'>no</option>
                              <option value='men'>mensual</option>
                              <option value='sem'>semestral</option>
                              <option value='anu'>anual</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Monto</label>
                            <input type="text" class="form-control" name="apnDesMon" id="apnDesMon" onchange="monAnu('apnDes',this.value,'apnDesMonA')" value=0>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Mon. Anual</label>
                            <input type="text" class="form-control" name="apnDesMonA" id="apnDesMonA" value=0>
                          </div>

                        </div>  <!-- fin inem desempleo -->

                          <!-- INEM AYUDA FAMILIAR -->

                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:16px"> &nbsp; Inem (ayuda familiar)</h1>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apnAyu" id="apnAyu" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                              <option value='MENSUAL'>MENSUAL</option>
                              <option value='SEMESTRAL'>SEMESTRAL</option>
                              <option value='ANUAL'>ANUAL</option>
                              <!-- <option value='no'>no</option>
                              <option value='men'>mensual</option>
                              <option value='sem'>semestral</option>
                              <option value='anu'>anual</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Monto</label>
                            <input type="text" class="form-control" name="apnAyuMon" id="apnAyuMon" onchange="monAnu('apnAyu',this.value,'apnAyuMonA')" value=0>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Mon. Anual</label>
                            <input type="text" class="form-control" name="apnAyuMonA" id="apnAyuMonA" value=0>
                          </div>

                        </div>  <!-- fin inem ayuda familiar -->

                          <!-- INEM - RAI RENTA ACTIVA DE INSERCIÓN-->

                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:17px"> &nbsp; Inem (RAI renta activa inserción)</h1>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apnRai" id="apnRai" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                              <option value='MENSUAL'>MENSUAL</option>
                              <option value='SEMESTRAL'>SEMESTRAL</option>
                              <option value='ANUAL'>ANUAL</option>
                              <!-- <option value='no'>no</option>
                              <option value='men'>mensual</option>
                              <option value='sem'>semestral</option>
                              <option value='anu'>anual</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Monto</label>
                            <input type="text" class="form-control" name="apnRaiMon" id="apnRaiMon" onchange="monAnu('apnRai',this.value,'apnRaiMonA')" value=0>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Mon. Anual</label>
                            <input type="text" class="form-control" name="apnRaiMonA" id="apnRaiMonA" value=0>
                          </div>
                        </div>  <!-- fin rai -->

                      </div>  <!-- FIN INEM AYUDAS -->


                                  <!-- SEGURIDAD SOCIAL -->
                      <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">

                                <!-- SS FAMILIA NUMEROSA-->
                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:16px"> &nbsp; Seg.Social (familia numerosa)</h1>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apsFam" id="apsFam" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                              <option value='MENSUAL'>MENSUAL</option>
                              <option value='SEMESTRAL'>SEMESTRAL</option>
                              <option value='ANUAL'>ANUAL</option>
                              <!-- <option value='no'>no</option>
                              <option value='men'>mensual</option>
                              <option value='sem'>semestral</option>
                              <option value='anu'>anual</option> -->
                            </select>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Monto</label>
                            <input type="text" class="form-control" name="apsFamMon" id="apsFamMon" onchange="monAnu('apsFam',this.value,'apsFamMonA')" value=0>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Mon. Anual</label>
                            <input type="text" class="form-control" name="apsFamMonA" id="apsFamMonA" value=0>
                          </div>

                        </div>  <!-- FIN SS FAMILIA NUMEROSA -->

                          <!-- SS MINUSVALIA -->
                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:16px"> &nbsp; Seg.Social (minusvalía)</h1>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apsMin" id="apsMin" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                              <option value='MENSUAL'>MENSUAL</option>
                              <option value='SEMESTRAL'>SEMESTRAL</option>
                              <option value='ANUAL'>ANUAL</option>
                            </select>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Monto</label>
                            <input type="text" class="form-control" name="apsMinMon" id="apsMinMon" onchange="monAnu('apsMin',this.value,'apsMinMonA')" value=0>
                          </div>

                          <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <label>Mon. Anual</label>
                            <input type="text" class="form-control" name="apsMinMonA" id="apsMinMonA" value=0>
                          </div>

                        </div>   <!-- FIN SS MINUSVALIA -->

                              <!-- SS TRANSPORTE -->
                        <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                          <h1 class="box box-title" style="font-size:17px"> &nbsp; Seg.Social (transporte)</h1>

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Otorgado</label>
                            <select class="form-control" name="apTra" id="apTra" value="">
                              <option value='NO' selected>NO</option>
                              <option value='SI'>SI</option>
                            </select>
                          </div>

                        </div>  <!-- FIN SS TRANSPORTE -->

                      </div> <!-- FIN SEGURIDAD SOCIAL AYUDAS -->

                    </div>  <!-- fin APOYOS RECIBIDOS -->


                        <!-- DOCUMENTOS -->
                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <div class="box-header">
                        <h4><i class="fa fa-file-text" aria-hidden="true"></i> &nbsp; Puede subir la documentación necesaria</h4>
                      </div>

                      <div class="form-group col-lg-12 col-md-6 col-sm-6 col-xs-12">
                        <label for="doctos" class="col-sm-2 control-label"></label>
                        <input type="file" class="form-control col-sm-10" name="doctos" id="doctos" accept="application/pdf">
                      </div>
                    </div> 
                        <!-- fin documentos para subir -->

                        <!-- GUARDAR O CANCELAR -->
                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                      <button class="btn btn-primary btn-lg" type="submit" id="btnGuardar"><i class="fa fa-save"></i> &nbsp Guardar</button>
                      <button class="btn btn-danger btn-lg" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"> &nbsp Cancelar</i>
                      </button>
                    </div>
                  
                  </div>  <!-- div que cierra el formulario para quede todo con el mismo color -->

                </form>  <!-- FIN FORMULARIO -->

            </div>    <!-- Panel box-body Fin formulario centro ok 4 -->

            

      <div class ="box-footer">
        Pie de página de Afiliados
      </div>

    </div>      <!-- /.box ok 3 -->  

  </section>    <!-- /.content ok 2 -->

</div>          <!-- /.content-wrapper  ok 1-->
  

          <!--Fin-Contenido ///////////////////////   -->



<?php
}
else {

  require 'noacceso.php';

}     // fin de petición alte Afiliados

require 'footer.php';
?>


<script type="text/javascript" src="scripts/afiliados.js"></script>

<body onkeypress="return pulsar(event)">

<script>
   function pulsar(e) {
    tecla = (document.all)?e.keyCode :e.which;
    return (tecla!=13); 
   }
</script>


<!--Funciones PAC-->

<script type="text/javascript">
  
  function ingAnual() {
    iM=document.getElementById("ingMen").value;
    cob=document.getElementById("cob").value;
    iA=0;

    if (iM>0) {

      if (cob>0) {
        iA= iM * cob;
        document.getElementById("ingAnu").value=parseFloat(iA);
      
      }else {
        document.getElementById("ingAnu").value=0;
      }
    }else {
      document.getElementById("ingAnu").value=0;
    }

    acumIng();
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


<script type="text/javascript">
  function monAnu(fr,mon,id){
      hFf=document.getElementById(fr).value;
      hFd=parseInt(mon); 
      hF=1;
      if (hFf=='sem') {
        hF=hFd*2;
      }else if (hFf=='men') {
        hF=hFd*12;
      }else if (hFf=='anu') {
        hF=parseFloat(hFd);
      }
      document.getElementById(id).value=hF;
      acumIng();
    }
</script>


<script type="text/javascript">
  function acumIng(){
    lI=parseFloat(document.getElementById("ingAnu").value);
    hF=parseFloat(document.getElementById("aphFamMonA").value);
    cA=parseFloat(document.getElementById("apcAliMonA").value);
    gR=parseFloat(document.getElementById("apgRenMonA").value);
    gA=parseFloat(document.getElementById("apgAlqMonA").value);
    gS=parseFloat(document.getElementById("apgSumMonA").value);
    gM=parseFloat(document.getElementById("apgMinMonA").value);
    gF=parseFloat(document.getElementById("apgFamMonA").value);
    gD=parseFloat(document.getElementById("apgDepMonA").value);
    nD=parseFloat(document.getElementById("apnDesMonA").value);
    nA=parseFloat(document.getElementById("apnAyuMonA").value);
    nR=parseFloat(document.getElementById("apnRaiMonA").value);
    sF=parseFloat(document.getElementById("apsFamMonA").value);
    sM=parseFloat(document.getElementById("apsMinMonA").value);
    ingNue=lI + hF + cA + gR + gA + gS + gM + gF + gD + nD + nA + nR + sF + sM;
    document.getElementById("ingTot").value = ingNue;
  }
</script>


<script type="text/javascript" >

  $(document).ready(function() {

    $("#tipoAlta").change(function(e) {

      if (($("#tipoAlta").val())=="C") {

        document.getElementById("monCon").value=35;
        document.getElementById("monIns").value=0;
        document.getElementById("monMes").value=0;
        totalPago();

      } else if (($("#tipoAlta").val())=="R") {

        document.getElementById("monCon").value=0;
        document.getElementById("monIns").value=30;
        document.getElementById("monMes").value=5;
        totalPago();

      }
    })
  })

</script>


  <script>
    /*==================================================
      Data Table Responsive
     ==================================================*/
        $(".tablas").DataTable();
   </script>









            <!-- VENTANA MODAL -->
            <!-- Modal agregar afiliado -->

          <div id="modalDniRepetido" class="modal fade" role="dialog">
            <!-- <div class="modal-dialog"> -->
            <div class="modal-dialog modal-sm">

              <!-- Modal content-->
              <div class="modal-content">

                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Atención afiliado</h4>
                </div>

                <div class="modal-body">
                  <!-- <p>El no.  documento está repetido.</p> -->
                  <label class="control-label col-sm-12 d-flex justify-content-center align-items-center col-auto">
                    <p>El no. del documento está repetido.</p>
                    <!-- <input type="text" name="codigo_DNI" id="codigo_DNI" style="font-size:large"> -->
                    <p id="demo" style="font-size:large">Este es el DNI repetido.</p>
                  </label>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                </div>

              </div>

            </div>
          </div>

               <!-- Modal agregar usuario -->

<script>

    /*==================================================
      ventana modal para comprobar DNI repetido
      ==================================================*/
      
  $("#numId").change(function() {

      // $('#codigo_DNI').val($(this).val());

      // recojo el no. de documento para comprobar en la BBDD
    
      var DniNo = $(this).val();

        // sesion storage para el DNI
        // Check browser support
        /*         if (typeof(Storage) !== "undefined") {
          // Store
          sessionStorage.setItem("dni", DniNo);
          // Retrieve
          alert( "storage= " + sessionStorage.getItem("dni"));
        } else {
            alert( "storage= " +  "Sorry, your browser does not support Web Storage...");
        } */


        //sessionStorage.setItem("dni", DniNo);
        //alert( "storage= " + sessionStorage.getItem("dni") );


      <?php


            // mirar esto...........
            /* <button class="btn btn-warning" onclick="mostrar('.$reg->id_afiliado.')"> */



            
        // GESTOR BBDD

        $hostname="localhost";
        $username="root";
        $password="";

        $dbname="dbpac";
        $tableAfiliados="afiliados";

        $iden = mysqli_connect($hostname, $username, $password) or die("Error " . mysqli_error($link));
        
        mysqli_ping($iden);
 
        if(!mysqli_select_db($iden, $dbname)) 
          die("Error: No existe la base de datos");


          // echo 'SE CONECTA Al SELECT <br>'; 
        $sentencia = "SELECT * FROM " . $tableAfiliados; 

        $resultado = mysqli_query($iden, $sentencia); 

        if(!$resultado) 
          die("Error: no se pudo realizar la consulta");


        //$phpVar1 = $_GET["w1"];

        // $numId=isset($_POST["numId"])? limpiarCadena($_POST["numId"]):"";



        // $dni = $_POST['numId'];
        // $dni = false;

        // $dni = "<script> document.write(DniNo) </script>";
        // $dni = "<script> sessionStorage.setItem('dni', DniNo)  </script>";
        
        // $_SESSION["dni"]="46051138D";
        //$dni = $_SESSION["dni"];

        //$dni = $_GET["numId"];
        //$dni = $_POST["msj"];
        
        //$dni = "46051138D";
        $dni = "333333";
        $userDni = false;
        
        while($fila = mysqli_fetch_assoc($resultado)) { 
              
            // echo '<td>' . $fila['identificacion'] . '</td><td>' . $fila['numId'] . '</td>'

            if ($fila['numId'] == $dni) {
              $userDni = true;

            }
        }   // fin del while


          // Libera la memoria del resultado
        mysqli_free_result($resultado);

          // Cierra la conexión con la base de datos 
        mysqli_close($iden);

      ?> 


/*     alert ("PASO EL POST" + "id_Afiliado= " + id_1Afiliado + " - " + valorNumAfil + 
        '<?php echo " - encontrado=" .$userDni ." DNI= " .$dni ?>' + " FIN"); */

    var js_userDni = "<?php echo $userDni ?>";

/*     alert ("PASO A MODAL 1..............." + js_userDni ); */

    if (js_userDni == 1){
      // userDni=true;
      /* alert ("PASO A MODAL 2..............."); */

     // if (userDni){
        // lanzo el modal

        $('#modalDniRepetido').modal();
        document.getElementById("demo").innerHTML = DniNo;
    
      //}
    }

      /* otra forma de llamar al modal
      $('#modalDniRepetido').modal({
        show: "true"
        }
        );
        */
  })

</script>


<!--finfuncionesPAC-->

<?php 
}
ob_end_flush();
?>