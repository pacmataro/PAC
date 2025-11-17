<?php
require_once "../modelos/rsociales.php";

$rsocial=new rsociales();

$id_rsocial=isset($_POST["id_rsocial"])? limpiarCadena($_POST["id_rsocial"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$rfc=isset($_POST["rfc"])? limpiarCadena($_POST["rfc"]):"";
$email=isset($_POST["email"])? $_POST["email"]:"";
$id_cliente=isset($_POST["id_cliente"])? limpiarCadena($_POST["id_cliente"]):"";
$ncomercial=isset($_POST["ncomercial"])? limpiarCadena($_POST["ncomercial"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($id_rsocial)){
			$rspta=$rsocial->insertar($nombre,$rfc,$email,$id_cliente,$ncomercial);
			echo $rspta ? "RazónSocial registrada exitósamente" : "No se registró la RazónSocial";
		}
		else{
			$rspta=$rsocial->editar($id_rsocial,$nombre,$rfc,$email,$id_cliente,$ncomercial);
			echo $rspta ? "RazónSocial actualizada exitósamente" : "No se actualizó la RazónSocial";
		}
	break;

	case 'desactivar':
		$rspta=$rsocial->desactivar($id_rsocial);
		echo $rspta ? "RazónSocial desactivada exitósamente" : "No se desactivó la RazónSocial";
	break;

	case 'activar':
		$rspta=$rsocial->activar($id_rsocial);
		echo $rspta ? "La RazónSocial se activó correctamente" : "El RazónSocial no se activó";
	break;

	case 'mostrar':
		$rspta=$rsocial->mostrar($id_rsocial);
		//Codificar el resultado utilizando json.
		echo json_encode($rspta);
	break;

	case 'listar':
		$rspta=$rsocial->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->id_rsocial.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->id_rsocial.')"><i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->id_rsocial.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_rsocial.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->nombre,
				"2"=>$reg->rfc,
				"3"=>$reg->email,
				"4"=>$reg->nombreC,
				"5"=>$reg->nombreP,
				"6"=>$reg->ncomercial,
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