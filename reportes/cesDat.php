<?php

/**
 * Modificado el: 11-09-2022
 * Por: jose luis c.
 * Motivo: ampliar string 'domicilio'
 */


//Activamos el almacenamiento en el buffer
ob_start();
if (strlen(session_id()) < 1)
  session_start();

if (!isset($_SESSION["nombre"])) {
  echo 'Debe ingresar al sistema correctamente para visualizar el reporte';
} else {
  if ($_SESSION['afiliados'] == 1) {

    //Incluímos a la clase FPDF
    require('../fpdf181/fpdf.php');
    // Configuramos PAGINA
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->SetAutoPagebreak(False);
    $pdf->SetMargins(0, 0, 0);

    require_once "../modelos/afiliados.php";
    $id_afiliado = $_GET["idE"];
    $afiliados = new Afiliados();
    $rspta = $afiliados->mostrarRep($id_afiliado)  or die('Error SQL : ' . $sql . mysqli_connect_error());
    $row_client = mysqli_fetch_row($rspta);
    mysqli_free_result($rspta);

    //

    $pdf->AddPage();

    //Logo
    $pdf->Image('logoN.png', 25, 10, 40, 24);
    //Número de asociado
    $num_asoc = str_pad(utf8_decode("CESIÓN DE DATOS"), 4, '0', STR_PAD_LEFT);
    $pdf->SetXY(24, 40);
    $pdf->SetFont("Arial", "BU", 12);
    $pdf->Cell(85, 8, $num_asoc, 0, 0, 'L');


    // Fecha y lugar
    $date_fact = date("d/m/Y");
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetXY(103, 15);
    // $pdf->Cell(60, 8, utf8_decode("Mataró, Barcelona a ") . $date_fact, 0, 0, 'R');
    $pdf->Cell(85, 8, utf8_decode("Mataró, Barcelona a ") . $date_fact, 0, 0, 'R');

    //Número de asociado
    $num_asoc = "Asociado No.: " . str_pad($row_client[1], 4, '0', STR_PAD_LEFT);
    $pdf->SetXY(103, 30);
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(85, 8, $num_asoc, 0, 0, 'R');


    //Nombre
    // $nombre = "Don / a: " . str_pad(utf8_decode($row_client[5]), 4, '0', STR_PAD_LEFT) . " " . str_pad(utf8_decode($row_client[6]), 4, '0', STR_PAD_LEFT) . " " . str_pad(utf8_decode($row_client[7]), 4, '0', STR_PAD_LEFT);
    $nombre = utf8_decode("D./D.ª: ") . utf8_decode($row_client[5]) . " " .  utf8_decode($row_client[6]) . " " . utf8_decode($row_client[7]);
    $pdf->SetXY(103, 35);
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(85, 8, $nombre, 0, 0, 'R');

    //Número de identificaci{on}
    // $identificacion = "DNI/NIE/Pas.: " . str_pad(utf8_decode($row_client[9]), 4, '0', STR_PAD_LEFT);
    $identificacion = "DNI/NIE/Pas.: " . utf8_decode($row_client[9]);

    $pdf->SetXY(103, 40);
    $pdf->SetFont("Arial", "B", 10);
    // $pdf->Cell(85, 8, $identificacion, 0, 0, 'L');
    $pdf->Cell(85, 8, $identificacion, 0, 0, 'R');

    //Domicilio 22=calle, 23=escalera(número, 24=piso, 25=puerta
    // $domicilio = "Domicilio: " . str_pad(utf8_decode($row_client[22]), 4, '0', STR_PAD_LEFT) ;
    $domicilio = "Domicilio: " . utf8_decode($row_client[22]) . " " . utf8_decode($row_client[23]) . ", " . utf8_decode($row_client[24]) . " " . utf8_decode($row_client[25]);
    // $pdf->SetXY(122, 45);
    $pdf->SetXY(103, 45);
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(85, 8, $domicilio, 0, 0, 'R');

    // Población
    $pdomicilio = utf8_decode("Población: ") . str_pad(utf8_decode($row_client[26]), 4, '0', STR_PAD_LEFT) . " " . str_pad(utf8_decode($row_client[27]), 4, '0', STR_PAD_LEFT);
    // $pdf->SetXY(122, 45);
    $pdf->SetXY(103, 50);
    $pdf->SetFont("Arial", "B", 10);
    $pdf->Cell(85, 8, $pdomicilio, 0, 0, 'R');



    //Nombre del archivo
    $nom_file = "Afiliado_" . str_pad($row_client[1], 4, '0', STR_PAD_LEFT) . ".pdf";

    $pdf->SetFont("Arial", "", 10);
    $pdf->SetXY(20, 69);
    $pdf->MultiCell(190, 7, utf8_decode("En el marco de la relación contractual que le una con la ASOCIACION PACCMATARO declara que:"), 0, "J");
    $pdf->SetFont("Arial", "", 10);
    $pdf->SetXY(20, 75);
    $pdf->MultiCell(170, 7, utf8_decode("
          En cumplimiento de lo establecido en la ley orgánica 15/1999, del 13 de Diciembre de Protección de Datos de Carácter Personal, RGPD UE 2016/976 le comunicamos que los datos que usted nos facilite quedarán incorporados y serán tratados en los ficheros titulares de la ASOCIACION PACCMATARO con el fin de poderle prestar nuestros servicios.
          Mediante la firma del presente documento usted da su consentimiento expreso para que la ASOCIACION PACCMATARO, pueda utilizar con un fin concreto los datos facilitados por usted, y manifiesta qu tiene pleno conocimiento de la circular informativa en la que se detallan los derechos que le conciernen en materia de protecci{on de datos de acuerdo a las medidas de seguridad.
          La ASOCIACION PACCMATARO se compromete a no revelar, ceder, distribuir y a tratar de forma confidencial bajo ningún concepto los datos de caracter personal facilitados ya no comunicar o ceder dicha información a terceros el desempeño de sus funciones y nunca para uso privado, excepto en el caso en que sea estrictamente necesario para el cumplimiento de la ley que ampare la cesión.
          Los compromisos anteriores permanecerán vigentes incluso después de extinguida, por cualquier causa, la relación que le une a la ASOCIACION PACCMATARO.
          Así mismo, le informamos de la posibilidad que tiene de ejercer los derechos de acceso rectificación, cancelación y oposición de sus datos de carácter personal mediante escrito dirigido a ASOCIACION PACCMATARO, Rda. Francesc Maciá 40, 08302 de Mataró.
          El incumplimiento de las normas contenidas en la circular informativa mencionada y, por tanto, en el Documento de Seguridad podrá considerarse como un quebrante de la buena fé contractual."), 0, "J");
    
          //Firma
    $firma = "Firma:___________________________ ";
    $pdf->SetXY(20, 240);
    $pdf->SetFont("Arial", "", 10);
    $pdf->Cell(200, 8, $firma, 0, 0, 'L');
    
    //dninie
    $ident = utf8_decode("Identificación: ") . str_pad($row_client[9], 4, '0', STR_PAD_LEFT);
    $pdf->SetXY(20, 245);
    $pdf->SetFont("Arial", "", 10);
    $pdf->Cell(200, 8, $ident, 0, 0, 'L');

    //Mostramos el documento pdf
    $pdf->Output();
  
  } else {
    echo 'No tiene permiso para visualizar el reporte';
  }
}
ob_end_flush();
