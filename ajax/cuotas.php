<?php
require_once "../modelos/cuotas.php"; 
 
$cuotas=new Cuotas();

$id_cuota=isset($_POST["id_cuota"])? limpiarCadena($_POST["id_cuota"]):"";
$idAfi=isset($_POST["id_afiliado"])? limpiarCadena($_POST["id_afiliado"]):"";
$fec=isset($_POST["fecAlt"])? limpiarCadena($_POST["fecAlt"]):"";
$ano=isset($_POST["ano"])? limpiarCadena($_POST["ano"]):"";	
$mon=isset($_POST["monTot"])? limpiarCadena($_POST["monTot"]):"";
$tip=isset($_POST["tipoAlta"])? limpiarCadena($_POST["tipoAlta"]):"";
$monto="";
$id_afiliado="";
$ing=0;


switch ($_GET["op"]){
	
	case 'guardaryeditar':
		if (empty($id_cuota)){
			$rspta=$cuotas->insertar($idAfi,$fec,$ano,$mon,$tip);
			$rsptaS=$cuotas->acuSal($idAfi,$mon);

		echo $rspta ? "Se registró exitósamente la cuota" : "No se registró por algún error";
		}else{
			$rspta=$cuotas->editar($id_cuota,$idAfi,$fec,$ano,$tip);
		echo $rspta ? "Se editó exitósamente la cuota" : "No se editó por algún error";
		}
	break;

	

	case 'desactivar':
		$rspta=$cuotas->desactivar($id_cuota);
		echo $rspta ? "cuotas desactivado exitósamente" : "No se desactivó el cuotas";
	break;

	case 'activar':
		$rspta=$cuotas->activar($id_cuota);
		echo $rspta ? "El cuotas se activó correctamente" : "El cuotas no se activó";
	break;

	case 'mostrar':
		$rspta=$cuotas->mostrar($id_cuota);
		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	break;
	//función para pagar cuota
	case 'pagar':
		$afi=$cuotas->afi($id_cuota);
		$afiR=$afi->fetch_object();
		$id_afiliado=$afiR->id_afiliado;
		$monto=$afiR->monto;
		$rspta=$cuotas->pagar($id_cuota,$id_afiliado,$monto);
		if ($rspta>0) {
			$ing=$cuotas->ingreso($id_cuota,$monto);
		}
		if ($ing>0) {
			$salAs=$cuotas->salA();
			$salAf=$salAs->fetch_object();
			$salA=$salAf->monto;
			$salN=$salA+$monto;
			$salNs=$cuotas->aboSal($salN);
		}
		echo $rspta ? "cuota pagada exitósamente!" : " No se pagó la cuota";
	break;
		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL
	case 'listar':
		$rspta=$cuotas->listar();
		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			$pagable='';
			if($reg->condicion>0){
				if ($reg->fecPag>0) {
					
				}else {
					$pagable='<button class="btn btn-success" onclick="pagar('.$reg->id_cuota.')"><i class="fa fa-money"></i>  Pagar</button>';
				}
			}
			$data[]=array(
				"0"=>($reg->condicion)?'<button class="btn btn-danger" onclick="desactivar('.$reg->id_cuota.')"><i class="fa fa-close"></i> Condonar</button>'.$pagable.'<button class="btn btn-warning" onclick="mostrar('.$reg->id_cuota.')"><i class="fa fa-pencil"></i>Editar</button>': 
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_cuota.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->id_cuota,
				"2"=>$reg->id_afiliado,
				"3"=>$reg->nombre,
				"4"=>$reg->apPat,
				"5"=>$reg->fecha,
				"6"=>$reg->ano,
				"7"=>$reg->monto,
				"8"=>$reg->tipo,
				"9"=>$reg->fecPag,
				"10"=>($reg->condicion)?'<span class="label bg-blue">Por Pagar</span>':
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