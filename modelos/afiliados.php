<?php 

//Incluimos inicialmente la conexión a la base de datos
require"../config/conexion.php"; 

Class Afiliados {

	//Implementamos nuestro constructor vacío para crear instancias sin enviar parámetros
	public function __construct() {

	}

	// Implementamos un método para GUARDAR/insertar registros

	public function insertar($idInt,$tipoAlta,
		$fecAlt,$mieDes,
		$afiNom,$apPat,$apMat,
		$afiId,$numId,$sex,$eCiv,$circ,$emp,
		$afiEsc,$afiEst,
		$afiTel,$afiCel,$afiMai,
		$extSit,$indSit,$monIns,$monMes,$monCon,$monTot,
		$cal,$esc,$pis,$pta,$pob,$cod,
		$vivAct,$vivCon,$vivPos,$vivApo,$vivBan,
		$des, $fecDes, $desNot,
		$abo,$serS,$mesE,
		$labSit,$mesAlt,$anoAlt, 
		$afiPais, $afiProfesion, $afiObjetivo
		) {

		$sql="INSERT INTO afiliados (idInt,tipoAlta,
			fechaAlta,mieDes,
			nombre,apPat,apMat,identificacion,numId,sexo,edoCivil,
			circulo,empadronado,escolaridad,estudiante,
			telefono,celular,mail,situacion,indoSit,saldo,
			calle,escalera,piso,puerta,poblacion,cpostal,
			reside,condiciones,posesion,apoderado,banco,
			desahucio,
			abogado,servicios,mesas,empleo,condicion,
			afi_Pais, afi_Profesion, afi_Objetivo) 
			VALUES ('$idInt','$tipoAlta',
			'$fecAlt','$mieDes',
			'$afiNom','$apPat','$apMat','$afiId','$numId','$sex',
			'$eCiv','$circ','$emp','$afiEsc','$afiEst','$afiTel',
			'$afiCel','$afiMai','$extSit','$indSit','$monTot','$cal',
			'$esc','$pis','$pta','$pob','$cod','$vivAct','$vivCon',
			'$vivPos','$vivApo','$vivBan',
			'$des',
			'$abo','$serS',
			'$mesE','$labSit','1', 
			'$afiPais', '$afiProfesion', '$afiObjetivo')";
	
			$idRet=ejecutarConsulta_retornarID($sql);

			
			if ($monIns>0) {
				$sqlIns="INSERT INTO cuotas (id_afiliado,fecha,ano,monto,tipo,condicion) VALUES ('$idInt','$mesAlt','$anoAlt','$monIns','Insc','1')";
				ejecutarConsulta($sqlIns);
			}

			if ($monMes>0) {
				$sqlMes="INSERT INTO cuotas (id_afiliado,fecha,ano,monto,tipo,condicion) VALUES ('$idInt','$mesAlt','$anoAlt','$monMes','Mens','1')";
				ejecutarConsulta($sqlMes);
			}

			if ($monCon>0) {
				$sqlCon="INSERT INTO cuotas (id_afiliado,fecha,ano,monto,tipo,condicion) VALUES ('$idInt','$mesAlt','$anoAlt','$monCon','Cons','1')";
				ejecutarConsulta($sqlCon);
			}
	
			return $idRet;		// DEVULVE LA ID DEL SQL DE conexion.php
	}


	// Función que guarda el desahucio programado,
	// también actualiza.

	public function desaP($rspta, $idInt, $fecDes, $desHora, $desNot, $des,
					$desDemanda, $desJuzgado, $desNumJuzgado, $desPobJuzgado) {

		$sql="INSERT INTO desahucios (id_afiliado, des_idInt,
			fecha,
			des_hora,
			notas,
			des_status, 
			condicion,
			des_demanda, des_juzgado, des_numjuzgado, des_pobjuzgado) 
			VALUES ('$rspta', '$idInt', '$fecDes', '$desHora', '$desNot', '$des','1',
			'$desDemanda', '$desJuzgado', '$desNumJuzgado', '$desPobJuzgado')";

		$desaP=ejecutarConsulta_retornarID($sql);
		
		return $desaP;
	}

	//Función que guarda el abogado

	public function abogA($rspta,$aboN,$aboT,$aboNot) {
		$sql="INSERT INTO abogados (id_afiliado,nombre,telefono,notas,condicion) VALUES ('$rspta','$aboN','$aboT','$aboNot','1')";
		$abogA=ejecutarConsulta_retornarID($sql);
		
		return $abogA;
	}
	
	//Función que guarda servicios sociales

	public function serS($rspta,$nomSer,$telSer,$notSer) {
		$sql="INSERT INTO servicios (id_afiliado,nombre,telefono,notas,condicion) VALUES ('$rspta','$nomSer','$telSer','$notSer','1')";
		$serS=ejecutarConsulta_retornarID($sql);
		
		return $serS;
	}

	//Función Mesa de Servicio

	public function mesE($rspta,$nomMes,$telMes,$notMes) {
		$sql="INSERT INTO mesas (id_afiliado,nombre,telefono,notas,condicion) VALUES ('$rspta','$nomMes','$telMes','$notMes','1')";
		$mesE=ejecutarConsulta_retornarID($sql);
		
		return $mesE;
	}

	//Función problemas que presenta
	public function proA($rspta,$prob) {
		$sql="INSERT INTO problemas (id_afiliado,problema) VALUES ('$rspta','$prob')";
		$proA=ejecutarConsulta($sql);
		
		return $proA;
	}

	//Función de solvencia
	public function ingresos($rspta,$ingMen,$cob,$ingAnu,$ingTot) {
		$sql="INSERT INTO solvencia (id_afiliado,ingMens,cobros,ingAnual,ingTotal,condicion) VALUES ('$rspta','$ingMen','$cob','$ingAnu','$ingTot','1')";
		$ing=ejecutarConsulta($sql);
		
		return $ing;
	}

	//Función de apoyos
	public function apoyos($afi,$frec,$mon,$monAnu,$apoyo) {
		$sql="INSERT INTO apoyos (id_afiliado,frec,mon,monAnu,apoyo,condicion) VALUES ('$afi','$frec','$mon','$monAnu','$apoyo','1')";
		$apo=ejecutarConsulta($sql);
		
		return $apo;
	}

			// EDITAR ACTUALIZA REGISTRO afiliados
			// Implemento un método para editar registros tabla afiliados
			
	public function editar($id_afiliado,$idInt,$tipoAlta,
		$fecAlt,$mieDes,$afiNom,$apPat,$apMat,$afiId,$numId,$sex,
		$eCiv,$circ,$emp,$afiEsc,$afiEst,$afiTel,$afiCel,$afiMai,
		$extSit,$indSit,$monTot,$cal,$esc,$pis,$pta,$pob,$cod,
		$vivAct,$vivCon,$vivPos,$vivApo,$vivBan,
		$des,
		$abo,$serS,
		$mesE,$labSit,
		$afiPais, $afiProfesion, $afiObjetivo) {

		$sql="UPDATE afiliados SET idInt='$idInt',tipoAlta='$tipoAlta',
			fechaAlta='$fecAlt',mieDes='$mieDes', nombre='$afiNom', 
			apPat='$apPat', apMat='$apMat', identificacion='$afiId',
			numId='$numId', sexo='$sex', edoCivil='$eCiv', circulo='$circ', 
			empadronado='$emp', 
			escolaridad='$afiEsc', estudiante='$afiEst', 
			telefono='$afiTel', celular='$afiCel', mail='$afiMai', 
			situacion='$extSit', 
			indoSit='$indSit',saldo='$monTot',
			calle='$cal',escalera='$esc',piso='$pis',puerta='$pta',
			poblacion='$pob',cpostal='$cod',reside='$vivAct',
			condiciones='$vivCon',posesion='$vivPos',apoderado='$vivApo',
			banco='$vivBan',
			desahucio='$des',
			abogado='$abo',
			servicios='$serS',mesas='$mesE',empleo='$labSit', 
			afi_Pais='$afiPais',
			afi_Profesion = '$afiProfesion',
			afi_Objetivo = '$afiObjetivo'
			WHERE id_afiliado='$id_afiliado'";

		return ejecutarConsulta($sql);			// DEVUELVE EL $QUERY
	}

	//Función que actualiza el abogado

	public function abogAUp($id_afiliado,$aboN,$aboT,$aboNot) {
		$sql2="UPDATE abogados SET nombre='$aboN',telefono='$aboT',notas='$aboNot' WHERE id_afiliado='$id_afiliado'";				
		$abogA=ejecutarConsulta_retornarID($sql2);
		
		return $abogA; 		// DEVUELVE LA ID DE ABOGADO
	}
	
	//Función que actualiza servicios sociales

	public function serSUp($id_afiliado,$nomSer,$telSer,$notSer) {
		$sql="UPDATE servicios SET nombre='$nomSer',telefono='$telSer',notas='$notSer' WHERE id_afiliado='$id_afiliado'";
		$serS=ejecutarConsulta_retornarID($sql);
		
		return $serS;	// DEVUELVE LA ID DE SERVICIOS
	}
	
	//Función Mesa de Servicio

	public function mesEUp($id_afiliado,$nomMes,$telMes,$notMes) {
		$sql="UPDATE mesas SET nombre='$nomMes',telefono='$telMes',notas='$notMes' WHERE id_afiliado='$id_afiliado'";
		$mesE=ejecutarConsulta_retornarID($sql);
		
		return $mesE;
	}

	// EDITAR FIN


	// Implemento un método para desactivar condicionante

	public function desactivar($id_afiliado) {
		$sql="UPDATE afiliados SET condicion='0' WHERE id_afiliado='$id_afiliado'";
		return ejecutarConsulta($sql);
	}

	// Implemento un método para activar condicionante 

	public function activar($id_afiliado){
		$sql="UPDATE afiliados SET condicion='1' WHERE id_afiliado='$id_afiliado'";
		return ejecutarConsulta($sql);
	}

	// Implemento un método para mostrar los datos de un registro consultado
	public function mostrar($id_afiliado) {

				/* 	$sql="SELECT *, afiliados.nombre AS nomAfi, 
				afiliados.telefono AS afiTel, 
				abogados.nombre AS nomAbo, 
				abogados.telefono AS telAbo, 
				abogados.notas AS notAbo, 
				servicios.nombre AS nomSer, 
				servicios.telefono AS telSer, 
				servicios.notas AS notSer, 
				mesas.nombre AS nomMes, 
				mesas.telefono AS telMes, 
				mesas.notas AS notMes,

				desahucios.fecha AS fecDes,
				desahucios.des_hora AS desHora,
				desahucios.notas AS desNot

				FROM afiliados 
				LEFT JOIN abogados ON afiliados.id_afiliado = abogados.id_afiliado 
				LEFT JOIN servicios ON afiliados.id_afiliado = servicios.id_afiliado 
				LEFT JOIN mesas ON afiliados.id_afiliado = mesas.id_afiliado 
				LEFT JOIN solvencia ON afiliados.id_afiliado = solvencia.id_afiliado 
				LEFT JOIN desahucios ON afiliados.id_afiliado = desahucios.id_afiliado 
				WHERE afiliados.id_afiliado='$id_afiliado'
				ORDER BY desahucios.id_desahucio DESC"; */

				$sql="SELECT *, afiliados.nombre AS nomAfi, 
				afiliados.telefono AS afiTel, 
				abogados.nombre AS nomAbo, 
				abogados.telefono AS telAbo, 
				abogados.notas AS notAbo, 
				servicios.nombre AS nomSer, 
				servicios.telefono AS telSer, 
				servicios.notas AS notSer, 
				mesas.nombre AS nomMes, 
				mesas.telefono AS telMes, 
				mesas.notas AS notMes
				FROM afiliados 
				LEFT JOIN abogados ON afiliados.id_afiliado = abogados.id_afiliado 
				LEFT JOIN servicios ON afiliados.id_afiliado = servicios.id_afiliado 
				LEFT JOIN mesas ON afiliados.id_afiliado = mesas.id_afiliado 
				LEFT JOIN solvencia ON afiliados.id_afiliado = solvencia.id_afiliado 
				WHERE afiliados.id_afiliado='$id_afiliado'";
				

		return ejecutarConsultaSimpleFila($sql);			// VOY A CONEXION
	}


	public function mostrarRep($id_afiliado)
	{ 
		$sql="SELECT * FROM afiliados WHERE id_afiliado='$id_afiliado'";
		return ejecutarConsulta($sql);
	}

	//Implemento método para mostrar todos los registros
	
	public function listar()
	{
		$sql="SELECT * FROM afiliados";
		return ejecutarConsulta($sql);
	}


}

?>