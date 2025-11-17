<?php
require_once "../modelos/ordenes.php"; 
 
$ordenes=new Ordenes();

$id_orden=isset($_POST["id_orden"])? limpiarCadena($_POST["id_orden"]):"";
$fec=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$des=isset($_POST["desc"])? limpiarCadena($_POST["desc"]):"";
$mon=isset($_POST["monto"])? limpiarCadena($_POST["monto"]):"";//ok	
$not=isset($_POST["notas"])? limpiarCadena($_POST["notas"]):"";


switch ($_GET["op"]){
	
	case 'guardaryeditar':
		if (empty($id_orden)){
			$rspta=$ordenes->insertar($fec,$des,$mon,$not);
			
			

		echo $rspta ? "Se registró exitósamente la ingreso" : "No se registró por algún error";
		}
	break;

	

	case 'desactivar':
		$rspta=$ordenes->desactivar($id_orden);
		echo $rspta ? "Orden desactivada exitósamente" : "No se desactivó la orden";
	break;

	case 'activar':
		$rspta=$ordenes->activar($id_orden);
		echo $rspta ? "La orden se activó correctamente" : "La orden no se activó";
	break;

	case 'mostrar':
		$rspta=$ordenes->mostrar($id_orden);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$ordenes->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-danger" onclick="desactivar('.$reg->id_orden.')"><i class="fa fa-close"></i></button>': 
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_orden.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->id_orden,
				"2"=>$reg->fecha,
				"3"=>$reg->descripcion,
				"4"=>$reg->monto,
				"5"=>$reg->notas,
				"6"=>$reg->saldo,
				"7"=>($reg->pagada)?'<span class="label bg-green">Pagada</span>':
 				'<span class="label bg-red">Pendiente</span>',
				"8"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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