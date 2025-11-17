<?php
//============================================================+
// File name   : example_048.php
// Begin       : 2021-02-19
// Last Update : 2021-02-19
//
// Description : Example 048 for TCPDF class
//               HTML tables and table headers
//
// Author: Nicola Asuni
//
// (c) Copyright:
//               Nicola Asuni
//               Tecnick.com LTD
//               www.tecnick.com
//               info@tecnick.com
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
$valorNumAfil = $_GET["v1"];		// 01 Num de Afiliado

$valorTipAlta = $_GET["v2"];			// 02 Tipo Alta (R o C)
    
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
$vPoses = $_GET["v27"];					// 27 Posesión
$vApode = $_GET["v28"];					// 28 Apoderado
$vBanc = $_GET["v29"];					// 29 Banco

 // Extranjería y Situación
$vSitu = $_GET["v30"];					    // 30 Situación
if ($vSitu == 'ord') {
    $vSitu = 'En orden';
}

$vCuotaIns = $_GET["v31"];					// 31 Cuotas Inscripción
if ($vCuotaIns === "undefined") {
    $vCuotaIns = "";
}

$vCuotaPri =$_GET["v32"];					// 32 Primer mes
if ($vCuotaPri === "undefined") {
    $vCuotaPri = "";
}

$vCuotaCon =$_GET["v33"];					// 33 Consulta
if ($vCuotaCon === "undefined") {
    $vCuotaCon = "";
}

$vCuotaTot = $_GET["v34"];					// 34 Total a pagar
if ($vCuotaTot === "undefined") {
    $vCuotaTot = "";
}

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
$vTelAb = $_GET["v40"];					// 40 Tel Abogado
$vNotAb = $_GET["v41"];					// 41 Not Abogado


 // Servicios sociales
$vOtorg = $_GET["v42"];					// 42 Servicios otorgados
$vNomSe = $_GET["v43"];					// 43 Nom de servicios
$vTelSe = $_GET["v44"];					// 44 Tel Servicios
$vNotSe = $_GET["v45"];					// 45 Not Servicios


  // Mes de emergencia
$vOtoMes = $_GET["v46"];					// 46 Mesa emergencia otorgada
$vNomMes = $_GET["v47"];					// 47 Nombre mesa
$vTelMes = $_GET["v48"];					// 48 Tel mesa
$vNotMes = $_GET["v49"];					// 49 Not mesa
 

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
$vAlimCar = "";					// x53 Alimentos Caritas
$vMontCar = "";					// x54 Monto caritas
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


//
// Configuraciones para cabecera
//


// $dataAvui = date("d.m.y");
setlocale(LC_TIME, "spanish");
$dataAvui = date("d.m.y");
$dataAvui = str_replace("/", "-", $dataAvui);			
$newDate = date("d-m-Y", strtotime($dataAvui));				
$dataAvui = strftime("%d de %B de %Y", strtotime($newDate));
//devuelve: Noviembre de 2017

// Cabecera
$Cabecera = '                             Impreso el día '
            .$dataAvui
            .'                                   '
            .            'Ficha de Afiliado No. '
            .$valorNumAfil;



// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');

// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set margins
//$pdf->SetMargins("7", "19", "7");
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

// $pdf->SetFont('helvetica', 'B', 13);
// $pdf->Write(0, '.. ', '', 0, 'L', true, 0, false, false, 0);   // Esto escribe 

$tbl = <<<EOD

<!-- TABLA CABECERA -->
<table>
    <tr>
        <td style="width: 155px">
            <img src="images/logoN2.jpg">
        </td>
        <td style="background-color:white; width: 150px">
             &nbsp; Tipo Alta 
        </td>
    </tr>
</table>

EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// ------------------ Bloque 2 Datos Personales-------

//$pdf->SetFont('helvetica', '', 12);

$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
  padding: 4px 1px; 
}

.tableInt {
   padding: 4px 3px;
   border-right: 1px solid black;
}
th {
    text-align: left;
    line-height: 12px;
    font-size: 11px;
    color: #FF0000;
   border-bottom: 0.5px solid #404040; 
   border-right: 25px solid white;   

}

td {
    text-align: left;
    line-height: 13px;
    font-size: 13px;
}

tr:nth-child(even) {
  background-color: #404040;

}

</style>

<!-- TABLA 1 -->

<table style= "border: 2px solid #404040;  border-right: 1px solid black;  ">

    <div style="text-align:center"> &nbsp; [Datos personales y Vivienda]</div>

<table class ="tableInt">  
    <tr>
        <th colspan="1">Afiliado </th>
        <th colspan="1"> &nbsp; Tipo Alta </th>
        <th colspan="1"> &nbsp; Ultima Fecha </th>
        <th colspan="1"> &nbsp; Miembro desde </th>
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp; Estado Civil</th>
    </tr>

    <tr>
        <td>$valorNumAfil</td>
        <td> &nbsp; $valorTipAlta</td>
        <td> &nbsp; $valorFechaAlta</td>
        <td> &nbsp;  $valorFechaMiembro</td>
        <td> &nbsp;  $valorEstCiv</td>
    </tr>

    <tr>
        <th colspan="1">Nombre</th>
        <th colspan="1"> &nbsp; Primer Apellido</th>
        <th colspan="1"> &nbsp;  Segundo Apellido</th>
        <th colspan="1"> &nbsp;  Sexo</th>
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp;  Padrón</th>
    </tr>

    <tr>
        <td>$valorNombre</td>
        <td> &nbsp;   $valorApPaterno</td>
        <td> &nbsp;  $valorApMaterno</td>
        <td> &nbsp;  $valorSexo</td>
        <td> &nbsp;  $valorPadron</td>
        
    </tr>

    <tr>
        <th colspan="2">Tipo / No. Indentificación</th>
        <th colspan="1"> &nbsp;  Circulo Familiar </th>
        <th colspan="1"> &nbsp;  Escolaridad</th>        
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp;  Estudiante</th>
        </tr>

    <tr>
        <td colspan="2">$valorTipIdent / $valorNumIdent</td>
        <td colspan="1"> &nbsp;  $valorCirFam</td>
        <td colspan="1"> &nbsp;  $valorEscola</td>        
        <td colspan="1"> &nbsp;  $valorEstudi</td>
        </tr>

    <tr>
        <th colspan="2">Email</th>
        <th colspan="1"> &nbsp; Teléfono</th>
        <th colspan="1"> &nbsp;  Móvil</th>
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp;  C.Postal</th>
    </tr>

    <tr>
        <td colspan="2">$valorEmail</td>
        <td colspan="1"> &nbsp; $valorTelefo</td>
        <td colspan="1"> &nbsp;  $valorMovil</td>
        <td colspan="1"> &nbsp;  $valorCpo</td>
    </tr>

    <tr>
        <th colspan="2">Calle </th>
        <th colspan="1"> &nbsp; Escalera / Piso</th>
        <th colspan="1"> &nbsp; Puerta</th>
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp; Población</th>

    </tr>

    <tr>
        <td colspan="2";>$valorCalle</td>
        <td colspan="1";> &nbsp;  - $valorEsc  &nbsp; / $valorPiso</td>
        <td colspan="1";> &nbsp;  $valorPta</td>
        <td colspan="1";> &nbsp;  $valorPob</td>

    </tr>

    <tr>
        <th colspan="1">Reside ahí </th>
        <th colspan="1"> &nbsp; Condiciones </th>
        <th colspan="1"> &nbsp; Posesión </th>
        <th colspan="1"> &nbsp; Apoderado </th>
        <th colspan="1" style="border-right: 1px solid black;"> &nbsp; Banco</th>
    </tr>

<tr>
    <td>$vResid</td>
    <td> &nbsp; $vCondi</td>
    <td> &nbsp; $vPoses</td>
    <td> &nbsp; $vApode</td>
    <td> &nbsp; $vBanc</td>
</tr>

<tr>
    <td></td>
</tr>

    </table>
</table>


EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------

// ------------------ Bloque 3 Vivienda -------

$pdf->SetFont('helvetica', '', 12);

$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
  padding: 3px;
 /*  border: 1px solid #404040; */

}

th {
    text-align: left;
    line-height: 12px;
    font-size: 11px;
    color: #FF0000;
   /* border: 1px solid #404040; */
   border-bottom: 0.5px solid #404040; 
   /* border-left: 25px solid white;  */
    border-right: 25px solid white;   

}

td {
    text-align: left;
    line-height: 13px;
    font-size: 13px;
    /*  border: 1px solid #404040;      */
    /*  border-bottom: 1px solid #ddd;  */
    /* border-left: 11px solid white;   */
    /* border-right: 11px solid white;  */
  }

tr:nth-child(even) {
  background-color: #404040;
}

</style>

<!-- TABLA 2 -->
<div style="text-align:center"> &nbsp; [Extranjeria y Cuotas]</div>
<table>  
    <tr>
        <th colspan="1">Situación </th>
        <th colspan="1"> &nbsp; Inscripción</th>
        <th colspan="1"> &nbsp; Primer mes</th>
        <th colspan="1"> &nbsp; Consulta</th>
        <th colspan="1"> &nbsp; Total a pagar</th>
    </tr>

    <tr>
        <td>$vSitu</td>
        <td> &nbsp; $vCuotaIns</td>
        <td> &nbsp; $vCuotaPri</td>
        <td> &nbsp; $vCuotaCon</td>
        <td> &nbsp; $vCuotaTot</td>        
    </tr>
</table>

<br>

<!-- TABLA 3 -->
<div style="text-align:center"> &nbsp; [Deshaucio]</div>
<table>  
    <tr>
        <th colspan="1">Dictado</th>
        <th colspan="1"> &nbsp; Fecha Deshaucio</th>
        <th colspan="3"> &nbsp; Nota Deshaucio</th>
    </tr>

    <tr>
        <td>$vDicta</td>
        <td> &nbsp; $vFecDes</td>
        <td> &nbsp; $vNotDes</td>
    </tr>
</table>

<br>

<!-- TABLA 4 -->
<div style="text-align:center"> &nbsp; [Abogado]</div>
<table>  
    <tr>
        <th colspan="1">Asignado</th>
        <th colspan="1"> &nbsp; Nombre Abogado</th>
        <th colspan="1"> &nbsp; Teléfono Abog.</th>
        <th colspan="1"> &nbsp; Notas Abogado</th>
    </tr>

    <tr>
        <td>$vAsign</td>
        <td> &nbsp; $vNomAb</td>
        <td> &nbsp; $vTelAb</td>
        <td> &nbsp; $vNotAb</td>
    </tr>
</table>

<br>

<!-- TABLA 5 -->
<div style="text-align:center"> &nbsp; [Servicios Sociales]</div>
<table>  
    <tr>
        <th colspan="1">Servicio Otorgado</th>
        <th colspan="1"> &nbsp; Nombre Serv.</th>
        <th colspan="1"> &nbsp; Teléfono Serv.</th>
        <th colspan="1"> &nbsp; Notas Serv.</th>
    </tr>

    <tr>
        <td>$vOtorg</td>
        <td> &nbsp; $vNomSe</td>
        <td> &nbsp; $vTelSe</td>
        <td> &nbsp; $vNotSe</td>
    </tr>
</table>

<br>

<!-- TABLA 6 -->
<div style="text-align:center"> &nbsp; [Mesa Emergencia]</div>
<table>  
    <tr>
        <th colspan="1">Mesa Otorgada</th>
        <th colspan="1"> &nbsp; Nombre Mesa</th>
        <th colspan="1"> &nbsp; Teléfono Mesa</th>
        <th colspan="1"> &nbsp; Notas Mesa</th>
    </tr>

    <tr>
        <td>$vOtoMes</td>
        <td> &nbsp; $vNomMes</td>
        <td> &nbsp; $vTelMes</td>
        <td> &nbsp; $vNotMes</td>
    </tr>
</table>

<br>

<!-- TABLA 7 -->
<div style="text-align:center"> &nbsp; [Ingresos - Solvencia]</div>
<table>  
    <tr>
        <th colspan="1">Situación Laboral</th>
        <th colspan="1"> &nbsp; Ingreso Mensual</th>
        <th colspan="1"> &nbsp; Ingreso Anual</th>
        <th colspan="1"> &nbsp; Ingreso Total</th>
    </tr>

    <tr>
        <td>$vSitLab</td>
        <td> &nbsp; $vIngMen</td>
        <td> &nbsp; $vIngAnu</td>
        <td> &nbsp; $vIngTot</td>
    </tr>
</table>


EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------


// ------------------ Bloque 4 Datos para modificar más adelante -------

$pdf->SetFont('helvetica', '', 12);

$tbl = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
  padding: 3px;
 /*  border: 1px solid #404040; */

}

th {
    text-align: left;
    line-height: 12px;
    font-size: 11px;
    color: #FF0000;
   /* border: 1px solid #404040; */
   border-bottom: 0.5px solid #404040; 
   /* border-left: 25px solid white;  */
    border-right: 25px solid white;   

}

td {
    text-align: left;
    line-height: 13px;
    font-size: 13px;
    /*  border: 1px solid #404040;      */
    /*  border-bottom: 1px solid #ddd;  */
    /* border-left: 11px solid white;   */
    /* border-right: 11px solid white;  */
  }

tr:nth-child(even) {
  background-color: #404040;
}

</style>

<!-- SALTO DE PÁGINA -->

<br pagebreak="true"/>

<!-- TABLA 3.1 -->
<div style="text-align:center"> &nbsp; [Problemas]</div>
<table>  
    <tr>
        <th colspan="1">Maltrato </th>
        <th colspan="1"> &nbsp; Desempleo</th>
        <th colspan="1"> &nbsp; Incapacidad</th>
    </tr>

    <tr>
        <td>$vMalTra</td>
        <td> &nbsp; $vDesEmp</td>
        <td> &nbsp; $vIncap</td>
    </tr>
</table>


<!-- TABLA 3.2 -->
<div style="text-align:center"> &nbsp; [Apoyos recibidos Hacienda]</div>
<table>  
    <tr>
        <th colspan="1">Familia Numerosa</th>
        <th colspan="1"> &nbsp; Monto Mensual Hacienda</th>
        <th colspan="1"> &nbsp; Monto Anual Hacienda</th>
    </tr>

    <tr>
        <td>$vFamNum</td>
        <td> &nbsp; $vMontHac</td>
        <td> &nbsp; $vMontAnuHa</td>
    </tr>
</table>

<!-- TABLA 3.3 -->
<div style="text-align:center"> &nbsp; [Otros apoyos recibidos]</div>
<table>  
    <tr nobr="true">
        <th colspan="1">Alimentos Caritas</th>
        <th colspan="1"> &nbsp; Monto Caritas</th>
        <th colspan="1"> &nbsp; Monto Anual Caritas</th>
        <th colspan="1"> &nbsp; Munic. Beca Comedor</th>
        <th colspan="1"> &nbsp; Alimentos Iglesia</th>

    </tr>

    <tr>
        <td>$vAlimCar</td>
        <td> &nbsp; $vMontCar</td>
        <td> &nbsp; $vMontAnuCa</td>
        <td> &nbsp; $vBecCom</td>
        <td> &nbsp; $vAlimIgl</td>
    </tr>
</table>


<!-- TABLA 3.4 -->
<div style="text-align:center"> &nbsp; [Apoyos Generalitar]</div>
<table>  
    <tr>
        <th colspan="1">Renta Garantizada</th>
        <th colspan="1"> &nbsp; Monto Mens. Gene.</th>
        <th colspan="1"> &nbsp; Monto Anual Gene. </th>
        <th colspan="1"> &nbsp; Alquiler Hip. Gene. </th>
        <th colspan="1"> &nbsp; Mensual Hip. Gene. </th>
        <th colspan="1"> &nbsp; Anual Hip. Gene. </th>
    </tr>

    <tr>
        <td>$vRentGar</td>
        <td> &nbsp; $vMontGen</td>
        <td> &nbsp; $vMontAnu</td>
        <td> &nbsp; $vAlqHip</td>
        <td> &nbsp; $vMontHip</td>
        <td> &nbsp; $vMensHip</td>
    </tr>
</table>


EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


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
