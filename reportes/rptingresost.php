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
if ($_SESSION['ingresos']==1)
{
 
//Incluímos a la clase PDF_MC_Table
require('PDF_MC_Table.php');
 
//Instanciamos la clase para generar el documento pdf
$pdf=new PDF_MC_Table();
 
//Agregamos la primera página al documento pdf
$pdf->AddPage();
 
//Seteamos el inicio del margen superior en 25 pixeles 
$y_axis_initial = 25;
 
//Seteamos el tipo de letra y creamos el título de la página. No es un encabezado no se repetirá
$pdf->SetFont('Arial','B',10);
 
$pdf->Cell(40,6,'',0,0,'C');
$pdf->Cell(200,6,'Reporte de Ingresos',1,0,'C'); 
$pdf->Ln(10);
 
//Creamos las celdas para los títulos de cada columna y le asignamos un fondo gris y el tipo de letra
$pdf->SetFillColor(232,232,232); 
$pdf->SetFont('Arial','B',10); 
$pdf->Cell(35,6,('id_ingresos'),1,0,'C',1);
$pdf->Cell(35,6,('concepto'),1,0,'C',1);
$pdf->Cell(35,6,('id_transaccion'),1,0,'C',1);
$pdf->Cell(35,6,('metodo'),1,0,'C',1);
$pdf->Cell(35,6,('comprobante'),1,0,'C',1);
$pdf->Cell(35,6,('monto'),1,0,'C',1);
$pdf->Cell(35,6,('fecha'),1,0,'C',1);
$pdf->Ln(10);
  
//Comenzamos a crear las filas de los registros según la consulta mysql 
require_once "../modelos/ingresos.php";
$ingresos = new Ingresos();

 $rspta = $ingresos->listarhoy();
 
//Implementamos las celdas de la tabla con los registros a mostrar
$pdf->SetWidths(array(35,35,35,35,35,35,35));
$total = 0;
 
while($reg= $rspta->fetch_object())
{  
    $id_ingresos = $reg->id_ingresos;
    $concepto =$reg->concepto;
    $id_transaccion =$reg->id_transaccion;
    $metodo =$reg->metodo;
    $comprobante =$reg->comprobante;
    $monto =number_format($reg->monto,2);
    $montoB =$reg->monto;
    $fecha =$reg->fecha;
    $total =$montoB + $total;

    $pdf->SetFont('Arial','',9);
    $pdf->Row(array($id_ingresos,$concepto,$id_transaccion,$metodo,$comprobante,$monto,$fecha));
}
$pdf->Ln(10);
$pdf->SetFillColor(232,232,232);
$pdf->Cell(25,6,'TOTAL',1,0,'C');
$pdf->Cell(50,6,(number_format($total,2)),1,0,'C');
 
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