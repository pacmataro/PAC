<?php
require_once "../modelos/ingresos.php"; 
 
$ingresos=new Ingresos();

$id_ingreso=isset($_POST["id_ingreso"])? limpiarCadena($_POST["id_ingreso"]):"";
$monto=isset($_POST["monto"])? limpiarCadena($_POST["monto"]):"";	
$tipo=isset($_POST["tipo"])? limpiarCadena($_POST["tipo"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$notas=isset($_POST["notas"])? limpiarCadena($_POST["notas"]):"";


switch ($_GET["op"]){
	
	case 'guardaryeditar':
		if (empty($id_ingreso)){
			$rspta=$ingresos->insertar($monto,$tipo,$fecha,$notas);
			$salAs=$ingresos->salA();
			$salAf=$salAs->fetch_object();
			$salA=$salAf->monto;
			$salN=$salA+$monto;
			$salNs=$ingresos->aboSal($salN);
			

		echo $rspta ? "$salNs Se registró exitósamente la ingreso" : "No se registró por algún error";
		}
	break;

	

	case 'desactivar':
		$rspta=$ingresos->desactivar($id_ingreso);
		echo $rspta ? "ingresos desactivado exitósamente" : "No se desactivó el ingresos";
	break;

	case 'activar':
		$rspta=$ingresos->activar($id_ingreso);
		echo $rspta ? "El ingresos se activó correctamente" : "El ingresos no se activó";
	break;

	case 'mostrar':
		$rspta=$ingresos->mostrar($id_ingreso);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$ingresos->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-danger" onclick="desactivar('.$reg->id_ingreso.')"><i class="fa fa-close"></i></button>': 
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_ingreso.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->id_cuota,
				"2"=>$reg->monto,
				"3"=>$reg->tipo,
				"4"=>$reg->fecha,
				"5"=>$reg->notas,
				"6"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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