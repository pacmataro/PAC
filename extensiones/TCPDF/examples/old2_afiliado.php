<?php
//============================================================+
// File name   : example_048.php
// Begin       : 2021-02-17
// Last Update : 2021-02-17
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


// Configuraciones para cabecera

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

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('PACC');
$pdf->SetTitle('Ficha-Afiliado');
$pdf->SetSubject('Informe-Afiliado');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,255), array(0,64,128));
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, '' , $Cabecera , array(0,0,255), array(0,0,0));
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetMargins("7", PDF_MARGIN_TOP, "7");
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
 $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/spa.php')) {
	require_once(dirname(__FILE__).'/lang/spa.php');
	$pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// Grupo de páginas
$pdf->startPageGroup();

// add a page
$pdf->AddPage();

// ------------------ Bloque 1 -------

// $pdf->SetFont('helvetica', 'B', 13);
// $pdf->Write(0, '.. ', '', 0, 'L', true, 0, false, false, 0);   // Esto escribe 

// ------------------ Bloque 2 Datos Personales-------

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

<!-- TABLA 1 -->
<div style="text-align:center"> &nbsp; [Datos personales y Vivienda]</div>
<table>  
    <tr>
        <th colspan="1">Afiliado </th>
        <th colspan="1"> &nbsp; Tipo Alta </th>
        <th colspan="1"> &nbsp; Ultima Fecha </th>
        <th colspan="1"> &nbsp; Miembro desde </th>
        <th colspan="1"> &nbsp; Estado Civil</th>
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
        <th colspan="1"> &nbsp;  Padrón</th>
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
        <th colspan="1"> &nbsp;  Estudiante</th>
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
        <th colspan="1"> &nbsp;  C.Postal</th>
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
        <th colspan="1"> &nbsp; Población</th>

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
        <th colspan="1"> &nbsp; Banco</th>
    </tr>

<tr>
    <td>$vResid</td>
    <td> &nbsp; $vCondi</td>
    <td> &nbsp; $vPoses</td>
    <td> &nbsp; $vApode</td>
    <td> &nbsp; $vBanc</td>
</tr>


    </table>


EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------

// ------------------ Bloque 3 Datos Personales-------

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


EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------


//Close and output PDF document
$pdf->Output('example_048-afiliado.pdf', 'I');

/*
$miAfiliado = new imprimirAfiliado();       // instancio la clase
$miAfiliado -> codigo = $_GET["codigo"]; 
$miAfiliado -> traerImpresionAfiliado();
*/


//============================================================+
// END OF FILE
//============================================================+

?>
