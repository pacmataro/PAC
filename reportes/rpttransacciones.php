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
if ($_SESSION['transacciones']==1)
{
 
//Inlcuímos a la clase PDF_MC_Table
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
$pdf->Cell(200,6,'Reporte de Transacciones',1,0,'C'); 
$pdf->Ln(10);
 
//Creamos las celdas para los títulos de cada columna y le asignamos un fondo gris y el tipo de letra
$pdf->SetFillColor(232,232,232); 
$pdf->SetFont('Arial','B',10); 
$pdf->Cell(30,6,('Id_transaccion'),1,0,'C',1);
$pdf->Cell(30,6,('Rsocial'),1,0,'C',1);
$pdf->Cell(30,6,('Fecha'),1,0,'C',1);
$pdf->Cell(30,6,('Monto'),1,0,'C',1);
$pdf->Cell(30,6,('Subtotal'),1,0,'C',1);
$pdf->Cell(30,6,('Comision'),1,0,'C',1);
$pdf->Cell(30,6,('Efectivo'),1,0,'C',1);
$pdf->Cell(30,6,('Transferencia'),1,0,'C',1);
$pdf->Cell(30,6,('Retorno'),1,0,'C',1);
$pdf->Ln(10); 
 
//Comenzamos a crear las filas de los registros según la consulta mysql
require_once "../modelos/Transacciones.php";  
     
$transacciones = new Transacciones();
 
$rspta = $transacciones->listarHoy();
  
//Implementamos las celdas de la tabla con los registros a mostrar 
$pdf->SetWidths(array(30,30,30,30,30,30,30,30,30,30));
$total = 0;

while($reg= $rspta->fetch_object())
{  
    $id_transaccion = $reg->id_transaccion;
    $id_rsocial =$reg->nomRS;
    $fecha =$reg->fecha;
    $monto =number_format($reg->monto,2);
    $montoB =$reg->monto;
    $subtotal =$reg->subtotal;
    $saldoComision =$reg->saldoComision; 
    $efectivo =$reg->efectivo;
    $transferencia =$reg->transferencia;
    $acumuladoEgresos =$reg->acumuladoEgresos;
    $total =$montoB + $total;

    $pdf->SetFont('Arial','',9);
    $pdf->Row(array($id_transaccion,$id_rsocial,$fecha,$monto,$subtotal,$saldoComision,$efectivo,$transferencia,$acumuladoEgresos));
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