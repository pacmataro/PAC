<?php
//============================================================+
// File name   : example_048.php
// Begin       : 2009-03-20
// Last Update : 2013-05-14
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

$valorCodigo = $_GET["codigo"];

 // Creamos la clase de impremir Afiliado

class imprimirAfiliado{
    
public $codigo;     // propiedad publica

public function traerImpresionAfiliado(){       // metodo publico

// Traemos la información del Afiliado
        
$valorCodigo = $this->codigo;
mostrar($valorCodigo);
        
}
}

// Include the main TCPDF library (search for installation path).
require_once('tcpdf_include.php');


// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

	//Page header
	public function Header() {
		// Logo
		$image_file = K_PATH_IMAGES.'tcpdf_logo.jpg';
		$this->Image($image_file, 15, 7 , 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, false, false);
		// Set font
		$this->SetFont('helvetica', 'B', 20);
		// Title
		$this->Cell(0, 15, '<< TCPDF Example 003 >>', 0, false, 'C', 0, '', 0, false, 'M', 'M');

	}

	// Page footer
	public function Footer() {
		// Position at 15 mm from bottom
		$this->SetY(-15);
		// Set font
		$this->SetFont('helvetica', 'I', 8);
		// Page number
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
	}
}

// create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Nicola Asuni');
$pdf->SetTitle('TCPDF Example 003');
$pdf->SetSubject('TCPDF Tutorial');
$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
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

// add a page
$pdf->AddPage();

// ------------------ Bloque 1 -------

$pdf->SetFont('helvetica', 'B', 15);
$pdf->Write(0, 'Impresión Afiliado2', '', 0, 'L', true, 0, false, false, 0);

// ------------------ Bloque 2 -------

$pdf->SetFont('helvetica', '', 8);

$tbl = <<<EOD
<table cellspacing="0" cellpadding="1" border="0">
    <tr>
        <td style="background-color-white; whidth:100px">
            <div style="font-size:13px; text-align:left; line-height:14px;" >
                <br> Afiliado: $valorCodigo
                <br> Dirección: Calle del carmen 91-15
            </div>
        </td>

        <td style="background-color-white; whidth:100px">
        <div style="font-size:13px; text-align:left; line-height:14px;" >
            <br> Teléfono: 932.123.123
            <br> Email: alledel@carm.es
        </div>
        </td>

        <td style="background-color-white; whidth:100px">
            <div style="font-size:13px; text-align:left; line-height:14px;" >
                <br> Numero Afiliado: 932.123.123
                <br> Nombre: alledelaman tercero
            </div>
        </td>


    </tr>
</table>
EOD;

$pdf->writeHTML($tbl, true, false, false, false, '');


// -----------------------------------------------------------------------------

//Close and output PDF document
$pdf->Output('example_048-afiliado.pdf', 'I');


$miAfiliado = new imprimirAfiliado();       // instancio la clase
$miAfiliado -> codigo = $_GET["codigo"]; 
$miAfiliado -> traerImpresionAfiliado();


//============================================================+
// END OF FILE
//============================================================+

?>
