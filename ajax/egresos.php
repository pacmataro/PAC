<?php
require_once "../modelos/egresos.php"; 
 
$egresos=new Egresos();

$id_egreso=isset($_POST["id_egreso"])? limpiarCadena($_POST["id_egreso"]):"";
$id_orden=isset($_POST["id_orden"])? limpiarCadena($_POST["id_orden"]):"";
$monto=isset($_POST["monto"])? limpiarCadena($_POST["monto"]):"";	
$tipo=isset($_POST["tipo"])? limpiarCadena($_POST["tipo"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$notas=isset($_POST["notas"])? limpiarCadena($_POST["notas"]):"";
$saldo=isset($_POST["saldo"])? limpiarCadena($_POST["saldo"]):"";


switch ($_GET["op"]){
	
	case 'guardaryeditar':
		if (empty($id_egreso)){
			$rspta=$egresos->insertar($id_orden,$monto,$tipo,$fecha,$notas);
			if ($rspta>0) {
				$salAs=$egresos->salA();
				$salAf=$salAs->fetch_object();
				$salA=$salAf->monto;
				$salN=$salA-$monto;
				$salNs=$egresos->carSal($salN);
				if ($id_orden>0) {
					$saldoN=$saldo-$monto;
					$pO=$egresos->pagOrd($id_orden,$saldoN);
				}
			}

		echo $rspta ? "$pO Se registró exitósamente la ingreso" : "No se registró por algún error";
		}
	break;

	

	case 'desactivar':
		$rspta=$egresos->desactivar($id_egreso);
		echo $rspta ? "egresos desactivado exitósamente" : "No se desactivó el egresos";
	break;

	case 'activar':
		$rspta=$egresos->activar($id_egreso);
		echo $rspta ? "El egresos se activó correctamente" : "El egresos no se activó";
	break;

	case 'mostrar':
		$rspta=$egresos->mostrar($id_egreso);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;

		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$egresos->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-danger" onclick="desactivar('.$reg->id_egreso.')"><i class="fa fa-close"></i></button>': 
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_egreso.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->id_orden,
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