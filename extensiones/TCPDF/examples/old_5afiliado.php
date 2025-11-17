<?php
//============================================================+
// File name   : example_048.php
// Begin       : 2021-02-21
// Last Update : 2021-02-21
//
//============================================================+

/**
 * Creates an example PDF TEST document using TCPDF
 * @package com.tecnick.tcpdf
 * @abstract TCPDF - Example: HTML tables and table headers
 * @author Nicola Asuni
 * @since 2009-03-20
 */


//
// RECOJO LAS VARIABLES ENVIADAS DESDE 'afiliados.js'
//
/* datos personales     / extranjeria   / vivienda
 * deshaucio            / abogado       / servicios sociales             
 * mesa de emergencia   / problemas     / ingresos  
 * apoyos recibidos     / generalitat      / inem
 * seguridad social  
 */

 // DATOS PERSONALES y vivienda
 // ---------------------------
$valorCodigo = $_GET["codigo"];				// 00 Codigo Interno Afiliado
$valorNumAfil = $_GET["v1"];		        // 01 Num de Afiliado

$valorTipAlta = $_GET["v2"];			    // 02 Tipo Alta (R o C)
    
    if ($valorTipAlta == 'R') {
        $valorTipAlta = 'Regular';
    } elseif ($valorTipAlta == 'C'){
        $valorTipAlta = 'Consulta';
    }

$valorFechaAlta = $_GET["v3"];			// 03 Fecha de alta (última fecha)
$valorFechaAlta = strftime("%d-%m-%Y", strtotime($valorFechaAlta));;

$valorFechaMiembro = $_GET["v4"];		// 04 Miembro desde
$valorFechaMiembro = strftime("%d-%m-%Y", strtotime($valorFechaMiembro));;

$valorNombre = $_GET["v5"];				// 05 Nombre
$valorApPaterno = $_GET["v6"];			// 06 Apellido Paterno

$valorApMaterno = $_GET["v7"];			// 07 Apellido Materno
$valorTipIdent = $_GET["v8"];			// 08 Tipo de Indentificación
$valorNumIdent = $_GET["v9"];			// 08 Número de Indentificación

$valorSexo = $_GET["v10"];				// 10 Sexo
if ($valorSexo == 'm') {
    $valorSexo = 'Masculino';
} elseif ($valorSexo == 'f'){
    $valorSexo = 'Femenino';
}

$valorCirFam = $_GET["v11"];				// 11 Circulo Familiar

$valorEstCiv = $_GET["v12"];				// 12 Estado Civil
if ($valorEstCiv == 'cas') {
    $valorEstCiv = 'Casado';
    } elseif ($valorEstCiv == 'sol'){
        $valorEstCiv = 'Soltero';
    } elseif ($valorEstCiv == 'div'){
        $valorEstCiv = 'divorciado';
    } elseif ($valorEstCiv == 'viu'){
        $valorEstCiv = 'viudo';
    } elseif ($valorEstCiv == 'par'){
        $valorEstCiv = 'Pareja de hecho';
}


$valorPadron = $_GET["v13"];				// 13 Padrón

$valorEscola = $_GET["v14"];				// 14 Escolaridad
if ($valorEscola == 'nul') {
    $valorEscola = 'Nula';
    } elseif ($valorEscola == 'pri'){
                $valorEscola = 'Primaria';
    } elseif ($valorEscola == 'sec'){
                $valorEscola = 'Secundaria';
    } elseif ($valorEscola == 'bac'){
            $valorEscola = 'Bachiller';
    } elseif ($valorEscola == 'uni'){
            $valorEscola = 'Universidad';
    } elseif ($valorEscola == 'Pos'){
            $valorEscola = 'Postgrado';
}

$valorEstudi = $_GET["v15"];				// 15 Estudiante
$valorTelefo  = $_GET["v16"];			    // 16 Teléfono
$valorMovil  = $_GET["v17"];				// 17 Móvil
$valorEmail  = $_GET["v18"];				// 18 Email

$valorCalle = $_GET["v19"];				    // 19 Calle
$valorEsc = $_GET["v20"];					// 20 Escalera
$valorPiso = $_GET["v21"];					// 21 Piso
$valorPta = $_GET["v22"];					// 22 Puerta

$valorPob = $_GET["v23"];					// 23 Población
$valorCpo = $_GET["v24"];					// 24 Codi Postal

$vResid = $_GET["v25"];					// 25 Reside ahí

$vCondi = $_GET["v26"];					// 26 Condicines vivienda
if ($vCondi == 'mal') {
    $vCondi = 'Malas';
}elseif ($vCondi == 'bue') {
    $vCondi = 'Buenas';
}

$vPoses = $_GET["v27"];					// 27 Posesión
if ($vPoses == 'hip') {
    $vPoses = 'Hipoteca';
}elseif ($vPoses == 'alq') {
    $vPoses = 'Alquiler';
}elseif ($vPoses == 'pre') {
    $vPoses = 'Precario';
}

$vApode = $_GET["v28"];					// 28 Apoderado
if ($vApode == 'ban') {
    $vApode = 'Banco';
}elseif ($vApode == 'pri') {
    $vApode = 'Privado';
}elseif ($vApode == 'soc') {
    $vApode = 'Social';
}

$vBanc = $_GET["v29"];					// 29 Banco

 // Extranjería y Situación
$vSitu = $_GET["v30"];					    // 30 Situación
if ($vSitu == 'ord') {
    $vSitu = 'En orden';
}

$vCuotaIns = $_GET["v31"];					// 31 Cuotas Inscripción
$vCuotaPri =$_GET["v32"];					// 32 Primer mes
$vCuotaCon =$_GET["v33"];					// 33 Consulta
$vCuotaTot = $_GET["v34"];					// 34 Total a pagar

// Deshaucios
 $vDicta = $_GET["v35"];					// 35 Dictado
 $vFecDes = $_GET["v36"];					// 36 Fecha Deshaucio

 $vNotDes = $_GET["v37"];					// 37 Nota Deshaucio
 if ($vNotDes === "undefined") {
     $vNotDes = "";
}

// Abogado
$vAsign = $_GET["v38"];					// 38 Abogado asignado

$vNomAb = $_GET["v39"];					// 39 Nom Abogado
if ($vNomAb === "null") {
    $vNomAb = "";
}

$vTelAb = $_GET["v40"];					// 40 Tel Abogado
if ($vTelAb === "null") {
    $vTelAb = "";
}

$vNotAb = $_GET["v41"];					// 41 Not Abogado
if ($vNotAb === "null") {
    $vNotAb = "";
}

 // Servicios sociales
$vOtorg = $_GET["v42"];					// 42 Servicios otorgados

$vNomSe = $_GET["v43"];					// 43 Nom de servicios
if ($vNomSe === "null") {
    $vNomSe = "";
}

$vTelSe = $_GET["v44"];					// 44 Tel Servicios
if ($vTelSe === "null") {
    $vTelSe = "";
}

$vNotSe = $_GET["v45"];					// 45 Not Servicios
if ($vNotSe === "null") {
    $vNotSe = "";
}


  // Mes de emergencia
$vOtoMes = $_GET["v46"];					// 46 Mesa emergencia otorgada

$vNomMes = $_GET["v47"];					// 47 Nombre mesa
if ($vNomMes === "null") {
    $vNomMes = "";
}

$vTelMes = $_GET["v48"];					// 48 Tel mesa
if ($vTelMes === "null") {
    $vTelMes = "";
}

$vNotMes = $_GET["v49"];					// 49 Not mesa
if ($vNotMes === "null") {
    $vNotMes = "";
}


// Ingresos - Solvencia
$vSitLab = $_GET["v50"];					// 50 Situacion laboral
if ($vSitLab === "des") {
    $vSitLab = "Desempleado";
}elseif ($vSitLab == 'emp'){
    $vSitLab = 'Empleo';
}elseif ($vSitLab == 'aut'){
    $vSitLab = 'Autónomo';
}

$vIngMen = $_GET["v51"];					// 51 Ingres Mensual
$vIngAnu = $_GET["v52"];					// 52 Ingres Anual
$vIngTot = $_GET["v53"];					// 53 Ingres Tot

//
// a partir de aqui, se deja para más adelante
// *******************************************

// Problemas
$vMalTra = "";				    	// 50 Mal trato
$vDesEmp = "";				    	// 51 Desempleo
$vIncap = "";				    	// 52 Incapacidad

// Apoyos recibidos Hacienda
$vFamNum = "";					// 50 Familia numerosa
$vMontHac = "";					// 51 Monto Haciendi
$vMontAnuHa = "";					// 52 Monto Anual Hacienda


// Apoyos recibidos Caritas
$vAlimCar = "";					    // x53 Alimentos Caritas
$vMontCar = "";					    // x54 Monto caritas
$vMontAnuCa= "";		    		// x55 Monto anual caritas

// Apoyos recibidos Municipal
$vBecCom = "";					    // x58 Beca comedor

// Apoyos recibidos Iglesia
$vAlimIgl = "";		            	// x57 Alimentos iglesia



 // Apoyos recibidos Generalitat
 $vRentGar = "";					// 58 Renta Garantizada
 $vMontGen = "";					// 59 Monto Generalitat
 $vMontAnu = "";					// 60 Monto anual ''
 
 // Alquiler - Hipoteca Generalitat
 $vAlqHip = "";					// 61 Otorganado
 $vMontHip= "";					// 62 Monto mensual hipoteca
 $vMensHip= "";					// 63 Monto anual



// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');

// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);


//
// Configuraciones para cabecera

// $dataAvui = date("d.m.y");
setlocale(LC_TIME, "spanish");
$dataAvui = date("d.m.y");
$dataAvui = str_replace("/", "-", $dataAvui);			
$newDate = date("d-m-Y", strtotime($dataAvui));				
$dataAvui = strftime("%d de %B de %Y", strtotime($newDate));
//devuelve: Noviembre de 2017

// Cabecera
$Cabecera = '          Impreso el día '
            .$dataAvui
            .'                        '
            .  'Ficha de Afiliado No. '
            .$valorNumAfil;

// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,255), array(0,64,128));
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, '' , $Cabecera , array(0,0,255), array(0,0,0));
$pdf->setFooterData(array(0,64,0), array(0,64,128));


// set margins
$pdf->SetMargins("7", "17", "7");
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
//$pdf->SetMargins("7", PDF_MARGIN_TOP, "7");
//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
 // $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

/*
// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/spa.php')) {
	require_once(dirname(__FILE__).'/lang/spa.php');
	$pdf->setLanguageArray($l);
}
*/

// ---------------------------------------------------------

// Grupo de páginas
$pdf->startPageGroup();

// add a page
$pdf->AddPage();


// ------------------ Bloque 1 -------

//$pdf->SetFont('helvetica', '', 12);

$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

.tableInt {
   padding: 4px 3px;
   border-right: 1px solid black;
}

th {
    text-align: left;
    line-height: 21px;    
    font-size: 11px;
    color: #FF0000;
}

td {
    text-align: left;
    line-height: 21px;
    font-size: 12px;
    border-bottom: 0.5px solid #404040;
    border-top: 0.5px solid #404040;
    border-left: 0.5px solid #404040;
    border-right: 0.5px solid #404040; 
}
.tdCap {
    text-align: center;
    border-top: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white; 
}
</style>

<!-- TABLA 1.1 -->

<table>
    <tr>
        <td colspan="5" class="tdCap"><br><h3>Datos personales</h3></td>
    </tr>
    <tr>
        <th colspan="1">Afiliado </th>
        <th colspan="1">Tipo Alta </th>
        <th colspan="1">Ultima Fecha </th>
        <th colspan="1">Miembro desde </th>
        <th colspan="1">Estado Civil</th>
    </tr>
    <tr>
        <td>$valorNumAfil</td>
        <td>$valorTipAlta</td>
        <td>$valorFechaAlta</td>
        <td>$valorFechaMiembro</td>
        <td>$valorEstCiv</td>
    </tr>

    <tr>
        <th colspan="1">Nombre</th>
        <th colspan="1">Primer Apellido</th>
        <th colspan="1">Segundo Apellido</th>
        <th colspan="1">Sexo</th>
        <th colspan="1">Padrón</th>
    </tr>
    <tr>
        <td>$valorNombre</td>
        <td>$valorApPaterno</td>
        <td>$valorApMaterno</td>
        <td>$valorSexo</td>
        <td>$valorPadron</td>
    </tr>

    <tr>
        <th colspan="2">Tipo / No. Indentificación</th>
        <th colspan="1">Circulo Familiar </th>
        <th colspan="1">Escolaridad</th>        
        <th colspan="1">Estudiante</th>
    </tr>
    <tr>
        <td colspan="2">$valorTipIdent / $valorNumIdent</td>
        <td colspan="1">$valorCirFam</td>
        <td colspan="1">$valorEscola</td>        
        <td colspan="1">$valorEstudi</td>
    </tr>

    <tr>
        <th colspan="2">Email</th>
        <th colspan="1">Teléfono</th>
        <th colspan="1">Móvil</th>
        <th colspan="1">C.Postal</th>
    </tr>
    <tr>
        <td colspan="2">$valorEmail</td>
        <td colspan="1">$valorTelefo</td>
        <td colspan="1">$valorMovil</td>
        <td colspan="1">$valorCpo</td>
    </tr>
</table>

<-- Tabla 1.2 -->

<table>
    <tr>
        <td colspan="5" class="tdCap"><br><h3>Vivienda</h3></td>
    </tr>

    <tr>
        <th colspan="2">Calle </th>
        <th colspan="1">Escalera / Piso</th>
        <th colspan="1">Puerta</th>
        <th colspan="1">&nbsp; Población</th>
    </tr>
    <tr>
        <td colspan="2";>$valorCalle</td>
        <td colspan="1";>$valorEsc / $valorPiso</td>
        <td colspan="1";>$valorPta</td>
        <td colspan="1";>$valorPob</td>
    </tr>

    <tr>
        <th colspan="1">Reside ahí </th>
        <th colspan="1">Condiciones </th>
        <th colspan="1">Posesión </th>
        <th colspan="1">Apoderado </th>
        <th colspan="1">Banco</th>
    </tr>
    <tr>
        <td>$vResid</td>
        <td>$vCondi</td>
        <td>$vPoses</td>
        <td>$vApode</td>
        <td>$vBanc</td>
    </tr>
</table>


EOD;
$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------

// ------------------ Bloque 2 ------- 

// $pdf->SetFont('helvetica', '', 12);
$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

.tableInt {
   padding: 4px 3px;
   border-right: 1px solid black;
}

th {
    text-align: left;
    line-height: 21px;    
    font-size: 11px;
    color: #FF0000;
}

td {
    text-align: left;
    line-height: 21px;
    font-size: 12px;
    border-bottom: 0.5px solid #404040;
    border-top: 0.5px solid #404040;
    border-left: 0.5px solid #404040;
    border-right: 0.5px solid #404040; 
}

.tdCap {
    text-align: center;
    border-top: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white; 
}
</style>

<!-- TABLA 2.1 -->

<table>
    <tr>
        <td colspan="5" class="tdCap"><h3>Extranjeria / Cuotas</h3></td>
    </tr>

    <tr>
        <th colspan="1">Situación </th>
        <th colspan="1">Inscripción</th>
        <th colspan="1">Primer mes</th>
        <th colspan="1">Consulta</th>
        <th colspan="1">Total a pagar</th>
    </tr>
    <tr>
        <td>$vSitu</td>
        <td>$vCuotaIns</td>
        <td>$vCuotaPri</td>
        <td>$vCuotaCon</td>
        <td>$vCuotaTot</td>        
    </tr>
</table>

<!-- TABLA 2.2 -->

<table>
    <tr>
        <td colspan="3" class="tdCap"><br><h3>Deshaucio</h3></td>
    </tr>

    <tr>
        <th colspan="1">Dictado</th>
        <th colspan="1">Fecha Deshaucio</th>
        <th colspan="1">Nota Deshaucio</th>
    </tr>
    <tr>
        <td>$vDicta</td>
        <td>$vFecDes</td>
        <td>$vNotDes</td>
    </tr>
</table>

<!-- TABLA 2.3 -->

<table>
    <tr>
        <td colspan="4" class="tdCap"><br><h3>Abogado</h3></td>
    </tr>

    <tr>
        <th colspan="1">Asignado</th>
        <th colspan="1">Nombre Abogado</th>
        <th colspan="1">Teléfono Abog.</th>
        <th colspan="1">Notas Abogado</th>
    </tr>
    <tr>
        <td>$vAsign</td>
        <td>$vNomAb</td>
        <td>$vTelAb</td>
        <td>$vNotAb</td>
    </tr>
</table>

<!-- TABLA 2.4 -->

<table>
    <tr>
    <td colspan="4" class="tdCap"><br><h3>Servicios Sociales</h3></td>
    </tr>

    <tr>
        <th colspan="1">Servicio Otorgado</th>
        <th colspan="1">Nombre Serv</th>
        <th colspan="1">Teléfono Serv</th>
        <th colspan="1">Notas Serv</th>
    </tr>
    <tr>
        <td>$vOtorg</td>
        <td>$vNomSe</td>
        <td>$vTelSe</td>
        <td>$vNotSe</td>
    </tr>
</table>

<!-- TABLA 2.5 -->

<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>

<table>
    <tr>
        <td colspan="4" class="tdCap"><br><h3>Mesa de Emergencia</h3></td>
    </tr>

    <tr>
        <th colspan="1">Mesa Otorgada</th>
        <th colspan="1">Nombre Mesa</th>
        <th colspan="1">Teléfono Mesa</th>
        <th colspan="1">Notas Mesa</th>
    </tr>
    <tr>
        <td>$vOtoMes</td>
        <td>$vNomMes</td>
        <td>$vTelMes</td>
        <td>$vNotMes</td>
    </tr>
</table>

<!-- TABLA 2.6 -->

<table>
    <tr>
        <td colspan="4" class="tdCap"><br><h3>Ingresos - Solvencia</h3></td>
    </tr>

    <tr>
        <th colspan="1">Situación Laboral</th>
        <th colspan="1">Ingreso Mensual</th>
        <th colspan="1">Ingreso Anual</th>
        <th colspan="1">Ingreso Total</th>
    </tr>
    <tr>
        <td>$vSitLab</td>
        <td>$vIngMen</td>
        <td>$vIngAnu</td>
        <td>$vIngTot</td>
    </tr>
</table>

EOD;
$pdf->writeHTML($tbl, true, false, false, false, '');

/*
<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>
*/

// -----------------------------------------------------------------------------


// ------------------ Bloque 3 Datos para modificar más adelante -------

$pdf->SetFont('helvetica', '', 12);
$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

.tableInt {
   padding: 4px 3px;
   border-right: 1px solid black;
}

th {
    text-align: left;
    line-height: 21px;    
    font-size: 11px;
    color: #FF0000;
}

td {
    text-align: left;
    line-height: 21px;
    font-size: 12px;
    border-bottom: 0.5px solid #404040;
    border-top: 0.5px solid #404040;
    border-left: 0.5px solid #404040;
    border-right: 0.5px solid #404040; 
}
.tdCap {
    text-align: center;
    border-top: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white; 
}
</style>


<!-- TABLA 3.1 -->

<table>
    <tr>
        <td colspan="3" class="tdCap"><h3>Problemas</h3></td>
    </tr>

    <tr>
        <th colspan="1">Maltrato </th>
        <th colspan="1">Desempleo</th>
        <th colspan="1">Incapacidad</th>
    </tr>
    <tr>
        <td>$vMalTra</td>
        <td>$vDesEmp</td>
        <td>$vIncap</td>
    </tr>
</table>


<!-- TABLA 3.2 -->
<table>
    <tr>
        <td colspan="3" class="tdCap"><br><h3>Apoyos recibidos Hacienda</h3></td>
    </tr>

    <tr>
        <th colspan="1">Familia Numerosa</th>
        <th colspan="1">Monto Mensual Hacienda</th>
        <th colspan="1">Monto Anual Hacienda</th>
    </tr>
    <tr>
        <td>$vFamNum</td>
        <td>$vMontHac</td>
        <td>$vMontAnuHa</td>
    </tr>
</table>

<!-- TABLA 3.3 -->

<table>
    <tr>
        <td colspan="5" class="tdCap"><br><h3>Otros apoyos recibidos</h3></td>
    </tr>

    <tr>
        <th colspan="1">Alimen. Caritas</th>
        <th colspan="1">Mont.Caritas</th>
        <th colspan="1">Anua.Caritas</th>
        <th colspan="1">Beca Comedor</th>
        <th colspan="1">Alimentos Iglesia</th>
    </tr>
    <tr>
        <td>$vAlimCar</td>
        <td>$vMontCar</td>
        <td>$vMontAnuCa</td>
        <td>$vBecCom</td>
        <td>$vAlimIgl</td>
    </tr>
</table>


<!-- TABLA 3.4 -->

<table>
    <tr>
        <td colspan="6" class="tdCap"><br><h3>Apoyos Generalitat</h3></td>
    </tr>

    <tr>
        <th colspan="1">Ren.Garantizada</th>
        <th colspan="1">Mens. Gene.</th>
        <th colspan="1">Anual Gene.</th>
        <th colspan="1">Alq.Hip.Gene.</th>
        <th colspan="1">Men.Hip.Gene.</th>
        <th colspan="1">An.Hip.Gene</th>
    </tr>
    <tr>
        <td>$vRentGar</td>
        <td>$vMontGen</td>
        <td>$vMontAnu</td>
        <td>$vAlqHip</td>
        <td>$vMontHip</td>
        <td>$vMensHip</td>
    </tr>
</table>

EOD;
$pdf->writeHTML($tbl, true, false, false, false, '');

/*
<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>
*/

//Close and output PDF document
$pdf->Output('afiliado.pdf', 'I');

/*
$miAfiliado = new imprimirAfiliado();       // instancio la clase
$miAfiliado -> codigo = $_GET["codigo"]; 
$miAfiliado -> traerImpresionAfiliado();
*/


//============================================================+
// END OF FILE
//============================================================+

?>
