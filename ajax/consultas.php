<?php 
require_once "../modelos/Consultas.php";  
 
$consulta=new Consultas();
 
 
switch ($_GET["op"]){
    case 'transaccionesfecha':
        $fecha_inicio=$_REQUEST["fecha_inicio"];
        $fecha_fin=$_REQUEST["fecha_fin"];
 
        $rspta=$consulta->transaccionesfecha($fecha_inicio,$fecha_fin);
        //Vamos a declarar un array
        $data= Array();
 
        while ($reg=$rspta->fetch_object()){
            $data[]=array(
                "0"=>$reg->fecha,
                "1"=>$reg->nombre,
                "2"=>$reg->monto,
                "3"=>$reg->numfactura,
                "4"=>$reg->efectivo,
                "5"=>$reg->transferencia,
                );
        }
        $results = array(
            "sEcho"=>1, //Información para el datatables
            "iTotalRecords"=>count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
            "aaData"=>$data);
        echo json_encode($results);
 
    break;
}
switch ($_GET["op"]){
    case 'egresosfecha':
        $fecha_inicio=$_REQUEST["fecha_inicio"];
        $fecha_fin=$_REQUEST["fecha_fin"];
 
        $rspta=$consulta->egresosfecha($fecha_inicio,$fecha_fin);
        //Vamos a declarar un array
        $data= Array();

 
        while ($reg=$rspta->fetch_object()){
            $data[]=array(
                "0"=>$reg->fecha,
                "1"=>$reg->nombre,
                "2"=>$reg->concepto,
                "3"=>$reg->metodo,
                "4"=>$reg->recibo,
                "5"=>$reg->monto,
                );
        }
        $results = array(
            "sEcho"=>1, //Información para el datatables
            "iTotalRecords"=>count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
            "aaData"=>$data);
        echo json_encode($results);
 
    break;
}
switch ($_GET["op"]){
    case 'ingresosfecha':
        $fecha_inicio=$_REQUEST["fecha_inicio"];
        $fecha_fin=$_REQUEST["fecha_fin"];
 
        $rspta=$consulta->ingresosfecha($fecha_inicio,$fecha_fin);
        //Vamos a declarar un array
        $data= Array();
 
        while ($reg=$rspta->fetch_object()){
            $data[]=array(
                "0"=>$reg->fecha,
                "1"=>$reg->nombre,
                "2"=>$reg->concepto,
                "3"=>$reg->metodo,
                "4"=>$reg->comprobante,
                "5"=>$reg->monto,
                );
        }
        $results = array(
            "sEcho"=>1, //Información para el datatables
            "iTotalRecords"=>count($data), //enviamos el total registros al datatable
            "iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
            "aaData"=>$data);
        echo json_encode($results);
 
    break;

}
?>