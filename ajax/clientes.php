<?php
require_once "../modelos/clientes.php";

$cliente=new Clientes();

$id_cliente=isset($_POST["id_cliente"])? limpiarCadena($_POST["id_cliente"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$email=isset($_POST["email"])? $_POST["email"]:"";
$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";
$id_promotor=isset($_POST["id_promotor"])? limpiarCadena($_POST["id_promotor"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($id_cliente)){
			$rspta=$cliente->insertar($nombre,$email,$telefono,$id_promotor);
			echo $rspta ? "Cliente registrado exitósamente" : "No se registró el cliente";
		}
		else{
			$rspta=$cliente->editar($id_cliente,$nombre,$email,$telefono,$id_promotor);
			echo $rspta ? "Cliente actualizado exitósamente" : "No se actualizó el cliente";
		}
	break;

	case 'desactivar':
		$rspta=$cliente->desactivar($id_cliente);
		echo $rspta ? "Cliente desactivado exitósamente" : "No se desactivó el cliente";
	break;

	case 'activar':
		$rspta=$cliente->activar($id_cliente);
		echo $rspta ? "El cliente se activó correctamente" : "El cliente no se activó";
	break;

	case 'mostrar':
		$rspta=$cliente->mostrar($id_cliente);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

	case 'listar':
		$rspta=$cliente->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->id_cliente.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->id_cliente.')"><i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->id_cliente.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_cliente.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->nombre,
				"2"=>$reg->email,
				"3"=>$reg->telefono,
				"4"=>$reg->id_promotor,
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