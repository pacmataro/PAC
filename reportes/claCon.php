<?php
//Activamos el almacenamiento en el buffer
ob_start();
if (strlen(session_id()) < 1) 
  session_start();
 
if (!isset($_SESSION["nombre"]))
{
  echo 'Debe ingresar al sistema correctamente para visualizar el reporte';
}
else
{
if ($_SESSION['afiliados']==1)
{
 
//Incluímos a la clase FPDF
require('../fpdf181/fpdf.php');
// Configuramos PAGINA
$pdf = new FPDF( 'P', 'mm', 'A4' );
$pdf->SetAutoPagebreak(False);
$pdf->SetMargins(0,0,0);

require_once "../modelos/afiliados.php";
$id_afiliado = $_GET["idE"]; 
$afiliados = new Afiliados();
$rspta = $afiliados->mostrarRep($id_afiliado)  or die ('Error SQL : ' .$sql .mysqli_connect_error() );
$row_client = mysqli_fetch_row($rspta);
mysqli_free_result($rspta);

//

        $pdf->AddPage();
        
        //Logo
        $pdf->Image('logoN.png', 25, 10, 40, 24);
        //Número de asociado
        $num_asoc = str_pad(utf8_decode("CLÁUSULAS DE CONFIDENCIALIDAD"), 4, '0', STR_PAD_LEFT);
        $pdf->SetXY( 60, 40 ); $pdf->SetFont( "Arial", "BU", 12); $pdf->Cell( 85, 8, $num_asoc, 0, 0, 'L');
        
        
        // Fecha y lugar
        $date_fact = date("d/m/Y");
        $pdf->SetFont('Arial','',10); $pdf->SetXY( 120, 15 );
        $pdf->Cell( 60, 8, utf8_decode("Mataró (Barcelona), a ") . $date_fact, 0, 0, '');
        //Número de asociado
        $num_asoc = "Asociado No.: " . str_pad($row_client[1], 4, '0', STR_PAD_LEFT);
        $pdf->SetXY( 128, 25 ); $pdf->SetFont( "Arial", "B", 10 ); $pdf->Cell( 85, 8, $num_asoc, 0, 0, 'L');

        //Nombre del archivo
        $nom_file = "Afiliado_" . str_pad($row_client[1], 4, '0', STR_PAD_LEFT) . ".pdf";

        $pdf->SetFont( "Arial", "", 10 ); $pdf->SetXY( 7, 55 ) ; $pdf->MultiCell(193, 7, utf8_decode("D./Dña. ") . $row_client[5] . " " . $row_client[6] . " " . $row_client[7] . utf8_decode("con Identificación No."). $row_client[9] . utf8_decode("en el marco de la relación contractual que le una con la ASOCIACION PACCMATARO declara que: 
          Como usuario autorizado para acceder a ficheros que contienen datos personales cuyo responsable es ASOCIACION PACCMATARO, manifiesto que tengo pleno conocimiento de la circular informativa en la que se me detallan las obligaciones que me conciernen en materia de protección de datos de acuerdo a las medidas de seguridad detalladas en el documento de seguridad
          Me comprometo a utilizar los recursos del sistema de información a los que tengo acceso únicamente para el desempeño de mis funciones y nunca para uso privador.
          Adí mismo, me comprometo a no revelar, ceder, distribuir, bajo ningún concepto, información a persona alguna ajena a la empresa, sin la debida autorización, excepto en el caso en que sea estrcitamente necesario para el cumplimiento de una ley que ampare la cesión.
          Los compromisos anteriores permanecerán vigentes incluso después de extinguida, por cualquier causa, la relación que me une a la ASOCIACION PACCMATARO.
          El incumplimiento por mi parte de las normas contenidas en la circular informativa mencionada y, por tanto, en el Documento de Seguridad podré considerarse como un quebranto de la buena fe contractual. Si el incumplimiento tuviera carácter doloso, sería responsable frente a los daños y perjuicios que para la ASOCIACION PACCMATARO se pudiesen derivar.
          El presente documento se basa teniendo en cuenta los requerimientos establecidas por el nuevo Reglamento General de Protección de Datos RGPD UR 2016/976 por la vigente ley orgánica 15/1999 del 13 de Diciembre de Protección de Datos de Carácter Personal."), 0, "J");
        //Firma
        $firma = "Nombre y Firma: ___________________________ ";
        $pdf->SetXY( 20, 240 ); $pdf->SetFont( "Arial", "B", 10 ); $pdf->Cell( 200, 8, $firma, 0, 0, 'C');
        // //dninie
        // $ident = utf8_decode("No.Identificación:___________________________ ");
        // $pdf->SetXY( 10, 235 ); $pdf->SetFont( "Arial", "B", 10 ); $pdf->Cell( 200, 8, $ident, 0, 0, 'C');
       

        //dninie
        $ident = utf8_decode("Identificación    : ") . str_pad($row_client[9], 4, '0', STR_PAD_LEFT);
        $pdf->SetXY( 78, 245 ); $pdf->SetFont( "Arial", "B", 10 ); $pdf->Cell( 200, 8, $ident, 0, 0, 'L');
             
//Mostramos el documento pdf
$pdf->Output();
}
else
{
  echo 'No tiene permiso para visualizar el reporte';
}
 
}
ob_end_flush();
?>