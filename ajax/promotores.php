<?php
require_once "../modelos/promotores.php";

$promotor=new Promotores();

$id_promotor=isset($_POST["id_promotor"])? limpiarCadena($_POST["id_promotor"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$comision=isset($_POST["comision"])? $_POST["comision"]:"";
$cutilidad=isset($_POST["cutilidad"])? $_POST["cutilidad"]:"";
$comisionint=isset($_POST["comisionint"])? $_POST["comisionint"]:"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$antesiva=isset($_POST["antesiva"])? limpiarCadena($_POST["antesiva"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($id_promotor)){
			$rspta=$promotor->insertar($nombre,$comision,$cutilidad,$comisionint,$telefono,$antesiva);
			echo $rspta ? "Promotor registrado exitósamente" : "No se registro el promotor";
		}
		else{
			$rspta=$promotor->editar($id_promotor,$nombre,$comision,$cutilidad,$comisionint,$telefono,$antesiva);
			echo $rspta ? "Promotor actualizado exitósamente" : "No se actualizó el promotor";
		}
	break;

	case 'desactivar':
		$rspta=$promotor->desactivar($id_promotor);
		echo $rspta ? "Promotor desactivado exitósamente" : "No se desactivó el promotor";
	break;

	case 'activar':
		$rspta=$promotor->activar($id_promotor);
		echo $rspta ? "El promotor se activó correctamente" : "El promotor no se activó";
	break;

	case 'mostrar':
		$rspta=$promotor->mostrar($id_promotor);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

	case 'listar':
		$rspta=$promotor->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->id_promotor.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->id_promotor.')"><i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->id_promotor.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_promotor.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->nombre,
				"2"=>$reg->comision,
				"3"=>$reg->cutilidad,
				"4"=>$reg->comisionint,
				"5"=>$reg->telefono,
				"6"=>$reg->antesiva,
				"7"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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