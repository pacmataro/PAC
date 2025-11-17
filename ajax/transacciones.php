<?php
require_once "../modelos/transacciones.php";

$transaccion=new Transacciones();

$id_transaccion=isset($_POST["id_transaccion"])? limpiarCadena($_POST["id_transaccion"]):"";
$id_tipo_transaccion=isset($_POST["id_tipo_transaccion"])? limpiarCadena($_POST["id_tipo_transaccion"]):"";
$id_rsocial=isset($_POST["id_rsocial"])? limpiarCadena($_POST["id_rsocial"]):"";
$id_promotor=isset($_POST["id_promotor"])? limpiarCadena($_POST["id_promotor"]):"";
$rfc=isset($_POST["rfc"])? limpiarCadena($_POST["rfc"]):"";
$concepto=isset($_POST["concepto"])? limpiarCadena($_POST["concepto"]):"";
$subtotal=isset($_POST["subtotal"])? limpiarCadena($_POST["subtotal"]):"";
$monto=isset($_POST["monto"])? limpiarCadena($_POST["monto"]):"";
$numFactura=isset($_POST["numFactura"])? limpiarCadena($_POST["numFactura"]):"";
$id_usuario=isset($_POST["id_usuario"])? limpiarCadena($_POST["id_usuario"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$id_cliente=isset($_POST["id_cliente"])? limpiarCadena($_POST["id_cliente"]):"";
$efectivo=isset($_POST["efectivo"])? limpiarCadena($_POST["efectivo"]):"";
$transferencia=isset($_POST["transferencia"])? limpiarCadena($_POST["transferencia"]):"";
$acumuladoIngresos=isset($_POST["acumuladoIngresos"])? limpiarCadena($_POST["acumuladoIngresos"]):"";
$saldoIngresos=isset($_POST["saldoIngresos"])? limpiarCadena($_POST["saldoIngresos"]):"";
$saldoPuebla=isset($_POST["saldoPuebla"])? limpiarCadena($_POST["saldoPuebla"]):"";
$acumuladoEgresos=isset($_POST["acumuladoEgresos"])? limpiarCadena($_POST["acumuladoEgresos"]):"";
$saldoEgresos=isset($_POST["saldoEgresos"])? limpiarCadena($_POST["saldoEgresos"]):"";
$saldoComision=isset($_POST["saldoComision"])? limpiarCadena($_POST["saldoComision"]):"";
$comisionInterna=isset($_POST["comisionInterna"])? limpiarCadena($_POST["comisionInterna"]):"";
$saldoUtilidad=isset($_POST["saldoUtilidad"])? limpiarCadena($_POST["saldoUtilidad"]):"";
$saldoFondeo=isset($_POST["saldoFondeo"])? limpiarCadena($_POST["saldoFondeo"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($id_transaccion)){
			$rspta=$transaccion->insertar($id_tipo_transaccion,$id_rsocial,$id_promotor,$rfc,$concepto,$subtotal,$monto,$numFactura,$id_usuario,$id_cliente,$efectivo,$transferencia,$acumuladoIngresos,$saldoIngresos,$saldoPuebla,$acumuladoEgresos,$saldoEgresos,$saldoComision,$comisionInterna,$saldoUtilidad,$saldoFondeo);
			echo $rspta ? "Transacción registrada exitósamente" : "No se registró la Transacción";
		}
		else{
			$rspta=$transaccion->editar($id_tipo_transaccion,$id_rsocial,$id_promotor,$rfc,$concepto,$subtotal,$monto,$numFactura,$id_usuario,$id_cliente,$efectivo,$transferencia,$acumuladoIngresos,$saldoIngresos,$saldoPuebla,$acumuladoEgresos,$saldoEgresos,$saldoComision,$comisionInterna,$saldoUtilidad,$saldoFondeo);
			echo $rspta ? "Transacción actualizada exitósamente" : "No se actualizó la Transacción";
		}
	break;

	case 'desactivar':
		$rspta=$transaccion->desactivar($id_transaccion);
		echo $rspta ? "Transacción desactivada exitósamente" : "No se desactivó la Transacción";
	break;

	case 'activar':
		$rspta=$transaccion->activar($id_transaccion);
		echo $rspta ? "La Transacción se activó correctamente" : "El Transacción no se activó";
	break;
 
	case 'mostrar':
		$rspta=$transaccion->mostrar($id_transaccion);
		//Codificar el resultado utilizando json.
		echo json_encode($rspta);
	break;

	case 'listar':
		$rspta=$transaccion->listar();
		//Declaro array para almacenar registros
		$data= Array();
 
		while ($reg=$rspta->fetch_object()){
			$data[]=array(
				"0"=>($reg->condicion)?	'<a target="_blanck" href="../vistas/ingresos.php?op=2&id_transaccion='.$reg->id_transaccion.'"><button class="btn btn-warning">Ingreso Puebla</button></a>'.'<a target="_blanck" href="../vistas/ingresos.php?op=1&id_transaccion='.$reg->id_transaccion.'"><button class="btn btn-success ">Fondeo</button></a>'.'<a target="_blanck" href="../vistas/ingresos.php?op=3&id_transaccion='.$reg->id_transaccion.'"><button class="btn ">PreFondeado</button></a>'.'<a target="_blanck" href="../vistas/egresos.php?id_transaccion='.$reg->id_transaccion.'"><button class="btn btn-info">Egresos</button></a>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->id_transaccion.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->id_transaccion.')"><i class="fa fa-check"></i></button>',
				"1"=>$reg->nomRS,
				"2"=>$reg->nombreP,
				"3"=>$reg->rfc,
				"4"=>$reg->concepto,
				"5"=>$reg->subtotal,
				"6"=>$reg->monto,
				"7"=>$reg->numFactura,
				"8"=>$reg->fecha,
				"9"=>$reg->efectivo,
				"10"=>$reg->transferencia,
				"11"=>$reg->acumuladoIngresos,
				"12"=>$reg->saldoIngresos,
				"13"=>$reg->saldoPuebla,
				"14"=>$reg->acumuladoEgresos,
				"15"=>$reg->saldoEgresos,
				"16"=>$reg->saldoComision,
				"17"=>$reg->comisionInterna,
				"18"=>$reg->saldoUtilidad,
				"19"=>$reg->saldoFondeo,
				"20"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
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