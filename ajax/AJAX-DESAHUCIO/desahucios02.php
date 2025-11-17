<?php
require_once "../modelos/desahucios.php"; 
 
$desahucios=new Desahucios();

	$id_desahucio=isset($_POST["id_desahucio"])? limpiarCadena($_POST["id_desahucio"]):"";
	$id_afiliado=isset($_POST["id_afiliado"])? limpiarCadena($_POST["id_afiliado"]):"";

	$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
	$notas=isset($_POST["notas"])? limpiarCadena($_POST["notas"]):"";
	$status=isset($_POST["status"])? limpiarCadena($_POST["status"]):"";

	$fechaReg=isset($_POST["fechaReg"])? limpiarCadena($_POST["fechaReg"]):"";
	$fechaRep=isset($_POST["fechaRep"])? limpiarCadena($_POST["fechaRep"]):"";

switch ($_GET["op"]){
	
	case 'guardaryeditar':

		if (empty($id_desahucio)) {
			$rspta=$desahucios->insertar($id_afiliado,
										$fecha,
										$notas,
										$fechaReg);

			echo $rspta ? "$rspta Se registró el desahucio" : "No se registró por algún error";
		
		} else {
			
				if ($status=='reprogramado') {
					
					$rsptaEd=$desahucios->editar($id_desahucio,$id_afiliado,$notas,$status,$fechaRep,$fechaReg,$fecha);
					
					if ($rsptaEd) {
						$rsptaIn=$desahucios->insertar($id_afiliado,$fechaRep,$notas,$fechaReg);
						
						if ($rsptaIn) {
							$rsptaDe=$desahucios->desactivar($id_desahucio);					}
					}

					echo $rsptaEd ? "$rsptaEd Se registró exitósamente la ingreso" : "No se registró por algún error";	
					
				} else {

					$rspta=$desahucios->editar($id_desahucio,$id_afiliado,$notas,$status,$fechaRep,$fechaReg,$fecha);
					echo $rspta ? "$rspta Se registró exitósamente la ingreso" : "No se registró por algún error";
				}
			}
	break;

	

	case 'desactivar':
		$rspta=$desahucios->desactivar($id_desahucio);
		echo $rspta ? "desahucios desactivado exitósamente" : "No se desactivó el desahucios";
	break;

	case 'activar':
		$rspta=$desahucios->activar($id_desahucio);
		echo $rspta ? "El desahucios se activó correctamente" : "El desahucios no se activó";
	break;

	case 'mostrar':
		$rspta=$desahucios->mostrar($id_desahucio);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	
	case 'listar':
		
		$rspta=$desahucios->listar();
			
			//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-danger" onclick="desactivar('.$reg->id_desahucio.')">
										<i class="fa fa-close"></i></button>'.'
										<button class="btn btn-warning" onclick="mostrar('.$reg->id_desahucio.')">
										<i class="fa fa-pencil"></i></button>': 
 										' <button class="btn btn-primary" onclick="activar('.$reg->id_desahucio.')">
										 <i class="fa fa-check"></i></button>',
				"1"=>$reg->id_desahucio,
				"2"=>$reg->fechaReg,
				"3"=>$reg->idInt,
				"4"=>$reg->nombre,
				"5"=>$reg->fecha,
				"6"=>$reg->des_hora,
				"7"=>$reg->notas,
				"8"=>$reg->des_status,
				"9"=>$reg->fechaRep,
				"10"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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