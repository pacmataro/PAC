<?php
require_once "../modelos/conteo.php";

$conteo=new Conteo();

$id_conteo=isset($_POST["id_conteo"])? limpiarCadena($_POST["id_conteo"]):"";
$_1000=isset($_POST["_1000"])? limpiarCadena($_POST["_1000"]):"";
$_500=isset($_POST["_500"])? limpiarCadena($_POST["_500"]):"";
$_200=isset($_POST["_200"])? limpiarCadena($_POST["_200"]):"";
$_100=isset($_POST["_100"])? limpiarCadena($_POST["_100"]):"";
$_50=isset($_POST["_50"])? limpiarCadena($_POST["_50"]):"";
$_20=isset($_POST["_20"])? limpiarCadena($_POST["_20"]):"";
$total=isset($_POST["total"])? limpiarCadena($_POST["total"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";


switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($id_conteo)){
			$rspta=$conteo->insertar($_1000,$_500,$_200,$_100,$_50,$_20,$total);
			echo $rspta ? "Conteo registrado exitósamente" : "No se registro el conteo";
		}
		else{
			$rspta=$conteo->editar($id_conteo,$_1000,$_500,$_200,$_100,$_50,$_20,$total);
			echo $rspta ? "Conteo actualizado exitósamente" : "No se actualizó el conteo";
		}
	break;

	case 'desactivar':
		$rspta=$conteo->desactivar($id_conteo);
		echo $rspta ? "Conteo desactivado exitósamente" : "No se desactivó el conteo";
	break;

	case 'activar':
		$rspta=$conteo->activar($id_conteo);
		echo $rspta ? "El conteo se activó correctamente" : "El conteo no se activó";
	break;

	case 'mostrar':
		$rspta=$conteo->mostrar($id_conteo);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;
		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$conteo->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->id_conteo.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->id_conteo.')"><i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->id_conteo.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_conteo.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->_1000,
				"2"=>$reg->_500,
				"3"=>$reg->_200,
				"4"=>$reg->_100,
				"5"=>$reg->_50,
				"6"=>$reg->_20,
				"7"=>$reg->total,
				"8"=>$reg->fecha,
				"9"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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