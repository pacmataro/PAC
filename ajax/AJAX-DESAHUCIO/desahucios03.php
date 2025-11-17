<?php
require_once "../modelos/desahucios.php"; 
 
$desahucios=new Desahucios();

	$id_desahucio=isset($_POST["id_desahucio"])? limpiarCadena($_POST["id_desahucio"]):"";
	$id_afiliado=isset($_POST["id_afiliado"])? limpiarCadena($_POST["id_afiliado"]):"";
	$desIdInt=isset($_POST["desIdInt"])? limpiarCadena($_POST["desIdInt"]):"";


	$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
	$desHora=isset($_POST["desHora"])? limpiarCadena($_POST["desHora"]):"";

	$notas=isset($_POST["notas"])? limpiarCadena($_POST["notas"]):"";
	$desStatus=isset($_POST["desStatus"])? limpiarCadena($_POST["desStatus"]):"";

	$fechaReg=isset($_POST["fechaReg"])? limpiarCadena($_POST["fechaReg"]):"";
	$fechaRep=isset($_POST["fechaRep"])? limpiarCadena($_POST["fechaRep"]):"";


switch ($_GET["op"]){
	
	case 'guardaryeditar':

			// ALTA DESAHUCIO
		if (empty($id_desahucio)) {

			$notas = mb_strtoupper($notas);
			$desStatus = mb_strtoupper($desStatus);
			
			$rspta=$desahucios->insertar($id_afiliado,
										$desIdInt,
										$fecha,
										$desHora,
										$notas,
										$desStatus,
										$fechaReg);

			echo $rspta ? "$rspta Se registró correctamente el desahucio (1) $desStatus " 
						: "<b>Atención!</b> No se registró por algún error";
		
		} else {		// ACTUALIZA DESAHUCIO

				$notas = mb_strtoupper($notas);
				$desStatus = mb_strtoupper($desStatus);

				$rspta=$desahucios->editar($id_desahucio,
								$id_afiliado, $desIdInt,
								$fecha, $desHora,
								$notas, $desStatus,
								$fechaRep, $fechaReg);

				echo $rspta ? "<br>($rspta) Se registró correctamente el desahucio (1) $desStatus" 
				: 
				"<b>Atención!</b> No se registró por algún error";
				
				$rsptafiliados=$desahucios->editarAfiliados($id_afiliado, $desStatus);
				
				echo $rsptafiliados ? "<br>($rsptafiliados) Se registró correctamente el desahucio (2) de Afiliado $desIdInt" 
								: 
								"<b>Atención!</b> No se registró por algún error";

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
			$rspta=$desahucios->mostrar($id_desahucio);			// 	modelos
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

				"1"=>'<small>' .$reg->id_desahucio .'</small>',								// No. DESAHUCIO
				/* "2"=>$reg->fechaReg, */								// ALTA
				"2"=>'<small>' .$reg->id_afiliado .'</small>',			// AFILIADO
				"3"=>'<b><big>'.$reg->des_idInt .'</big></b>', 					// Id Afiliado
				"4"=>$reg->nombre, 						// NOM
				"5"=>$reg->fecha,						// FECHA DESAHUCIO
				"6"=>$reg->des_hora,					// HORA
				"7"=>$reg->notas,						// NOTAS
				"8"=>$reg->des_status,					// PROGRAMADO, EJECUTADO, REPROGRAMADO
				"9"=>$reg->fechaRep,					// FECHA REPROGRAMADO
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