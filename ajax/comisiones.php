<?php
require_once "../modelos/comisiones.php"; 
 
$comisiones=new Comisiones();

$id_movSamir=isset($_POST["id_movSamir"])? limpiarCadena($_POST["id_movSamir"]):"";
$id_transaccion=isset($_POST["id_transaccion"])? limpiarCadena($_POST["id_transaccion"]):"";
$metodo=isset($_POST["metodo"])? limpiarCadena($_POST["metodo"]):"";

$monto=isset($_POST["monto"])? limpiarCadena($_POST["monto"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$saldoNbComisiones=isset($_POST["saldoNbComisiones"])? limpiarCadena($_POST["saldoNbComisiones"]):"";


switch ($_GET["op"]){
	case 'guardaryeditar':
		{
			$rspta=$comisiones->cargoSamir($metodo,$monto,$fecha,$saldoNbComisiones);
			echo $rspta ? "Cargo guardado exitósamente" : "No se guardó el cargo";
		}
	break;

	case 'desactivar':
		$rspta=$comisiones->desactivar($id_movSamir);
		echo $rspta ? "Egresos desactivado exitósamente" : "No se desactivó el egresos";
	break;

	case 'activar':
		$rspta=$comisiones->activar($id_movSamir);
		echo $rspta ? "El egresos se activó correctamente" : "El egresos no se activó";
	break;

	case 'mostrar':
		$rspta=$comisiones->mostrar($id_movSamir);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;
		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$comisiones->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>$reg->metodo,
				"1"=>$reg->monto,
				"2"=>$reg->id_transaccion,
				"3"=>$reg->fecha,
				"4"=>($reg->cargoAbono)?'<span class="label bg-green">Abono</span>':
 				'<span class="label bg-red">Cargo</span>',
				"5"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
 				'<span class="label bg-red">Desactivado</span>'
 				);
		}
		$results = array(
			"sEcho"=>1, //información para el datatables
			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
			"iTotalDisplayRecords"=>count($data), //enviamos el total de registros a visualizar
			"aaData"=>$data);
			echo json_encode($results);
	break;

}

?>