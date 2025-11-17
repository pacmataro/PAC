<?php
require_once "../modelos/afiliados.php"; 
 

// DATOS PERSONALES incializo las variables que voy a usar

	$afiliados=new Afiliados();

	$id_afiliado=isset($_POST["id_afiliado"])? limpiarCadena($_POST["id_afiliado"]):"";
	$idInt=isset($_POST["idInt"])? limpiarCadena($_POST["idInt"]):"";
	$tipoAlta=isset($_POST["tipoAlta"])? limpiarCadena($_POST["tipoAlta"]):"";

	$fecAlt=isset($_POST["fecAlt"])? limpiarCadena($_POST["fecAlt"]):"";
	$mieDes=isset($_POST["mieDes"])? limpiarCadena($_POST["mieDes"]):"";

	$mesAct= date("m");

	if ($mesAct="01") {
		$mesAlt="Enero";
		
		}elseif ($mesAct="02") {
		$mesAlt="Febrero";
		
		}elseif ($mesAct="03") {
		$mesAlt="Marzo";

		}elseif ($mesAct="04") {
		$mesAlt="Abril";
		
		}elseif ($mesAct="05") {
		$mesAlt="Mayo";
		
		}elseif ($mesAct="06") {
		$mesAlt="Junio";

		}elseif ($mesAct="07") {
		$mesAlt="Julio";

		}elseif ($mesAct="08") {
		$mesAlt="Agosto";

		}elseif ($mesAct="09") {
		$mesAlt="Septiembre";

		}elseif ($mesAct="10") {
		$mesAlt="Octubre";

		}elseif ($mesAct="11") {
		$mesAlt="Noviembre";

		}elseif ($mesAct="12") {
		$mesAlt="Diciembre";
	};

	$anoAlt=date("Y");

	
	$afiNom=isset($_POST["afiNom"])? limpiarCadena($_POST["afiNom"]):"";
	$apPat=isset($_POST["apPat"])? limpiarCadena($_POST["apPat"]):"";
	$apMat=isset($_POST["apMat"])? limpiarCadena($_POST["apMat"]):"";

	$afiId=isset($_POST["afiId"])? limpiarCadena($_POST["afiId"]):"";
	$numId=isset($_POST["numId"])? limpiarCadena($_POST["numId"]):"";

	$sex=isset($_POST["sex"])? limpiarCadena($_POST["sex"]):"";
	$eCiv=isset($_POST["eCiv"])? limpiarCadena($_POST["eCiv"]):"";
	$circ=isset($_POST["cirFam"])? limpiarCadena($_POST["cirFam"]):"";
	$emp=isset($_POST["emp"])? limpiarCadena($_POST["emp"]):"";
	$afiEsc=isset($_POST["afiEsc"])? limpiarCadena($_POST["afiEsc"]):"";
	$afiEst=isset($_POST["afiEst"])? limpiarCadena($_POST["afiEst"]):"";
	$afiTel=isset($_POST["afiTel"])? limpiarCadena($_POST["afiTel"]):"";
	$afiCel=isset($_POST["afiCel"])? limpiarCadena($_POST["afiCel"]):"";
	$afiMai=isset($_POST["afiMai"])? limpiarCadena($_POST["afiMai"]):"";

// EXTRANJERIA	
	$extSit=isset($_POST["extSit"])? limpiarCadena($_POST["extSit"]):"";
	$indSit=isset($_POST["indSit"])? limpiarCadena($_POST["indSit"]):"";
	$monIns=isset($_POST["monIns"])? limpiarCadena($_POST["monIns"]):"";
	$monMes=isset($_POST["monMes"])? limpiarCadena($_POST["monMes"]):"";
	$monCon=isset($_POST["monCon"])? limpiarCadena($_POST["monCon"]):"";
	$monTot=isset($_POST["monTot"])? limpiarCadena($_POST["monTot"]):"";

// VIVIENDA
	$cal=isset($_POST["cal"])? limpiarCadena($_POST["cal"]):"";
	$esc=isset($_POST["esc"])? limpiarCadena($_POST["esc"]):"";
	$pis=isset($_POST["pis"])? limpiarCadena($_POST["pis"]):"";
	$pta=isset($_POST["pta"])? limpiarCadena($_POST["pta"]):"";
	$pob=isset($_POST["pob"])? limpiarCadena($_POST["pob"]):"";
	$cod=isset($_POST["cod"])? limpiarCadena($_POST["cod"]):"";

//VIVIENDA 2
	$vivAct=isset($_POST["vivAct"])? limpiarCadena($_POST["vivAct"]):"";
	$vivCon=isset($_POST["vivCon"])? limpiarCadena($_POST["vivCon"]):"";
	$vivPos=isset($_POST["vivPos"])? limpiarCadena($_POST["vivPos"]):"";
	$vivApo=isset($_POST["vivApo"])? limpiarCadena($_POST["vivApo"]):"";
	$vivBan=isset($_POST["vivBan"])? limpiarCadena($_POST["vivBan"]):"";

//DESAHUCIO
	$des=isset($_POST["des"])? limpiarCadena($_POST["des"]):"";
	$fecDes=isset($_POST["fecDes"])? limpiarCadena($_POST["fecDes"]):"";
	$desHora=isset($_POST["desHora"])? limpiarCadena($_POST["desHora"]):""; 
	$desNot=isset($_POST["desNot"])? limpiarCadena($_POST["desNot"]):""; 

	$desDemanda=isset($_POST["desDemanda"])? limpiarCadena($_POST["desDemanda"]):"";
	$desJuzgado=isset($_POST["desJuzgado"])? limpiarCadena($_POST["desJuzgado"]):"";
	$desNumJuzgado=isset($_POST["desNumJuzgado"])? limpiarCadena($_POST["desNumJuzgado"]):"";
	$desPobJuzgado=isset($_POST["desPobJuzgado"])? limpiarCadena($_POST["desPobJuzgado"]):"";
	
//ABOGADO
	$abo=isset($_POST["asiAbo"])? limpiarCadena($_POST["asiAbo"]):"";
	$aboN=isset($_POST["nomAbo"])? limpiarCadena($_POST["nomAbo"]):"";
	$aboT=isset($_POST["telAbo"])? limpiarCadena($_POST["telAbo"]):"";
	$aboNot=isset($_POST["notAbo"])? limpiarCadena($_POST["notAbo"]):"";

//SERVICIOS SOCIALES
	$serS=isset($_POST["asiSer"])? limpiarCadena($_POST["asiSer"]):"";
	$nomSer=isset($_POST["nomSer"])? limpiarCadena($_POST["nomSer"]):"";
	$telSer=isset($_POST["telSer"])? limpiarCadena($_POST["telSer"]):"";
	$notSer=isset($_POST["notSer"])? limpiarCadena($_POST["notSer"]):"";

//MESA DE SERVICIO
	$mesE=isset($_POST["asiMes"])? limpiarCadena($_POST["asiMes"]):"";
	$nomMes=isset($_POST["nomMes"])? limpiarCadena($_POST["nomMes"]):"";
	$telMes=isset($_POST["telMes"])? limpiarCadena($_POST["telMes"]):"";
	$notMes=isset($_POST["notMes"])? limpiarCadena($_POST["notMes"]):"";

//PROBLEMAS
	$proMal=isset($_POST["proMal"])? limpiarCadena($_POST["proMal"]):"";
	$proDes=isset($_POST["proDes"])? limpiarCadena($_POST["proDes"]):"";
	$proInc=isset($_POST["proInc"])? limpiarCadena($_POST["proInc"]):"";

//laboral
	$labSit=isset($_POST["labSit"])? limpiarCadena($_POST["labSit"]):"";
	$ingMen=isset($_POST["ingMen"])? limpiarCadena($_POST["ingMen"]):"";
	$cob=isset($_POST["cob"])? limpiarCadena($_POST["cob"]):"";
	$ingAnu=isset($_POST["ingAnu"])? limpiarCadena($_POST["ingAnu"]):"";
	$ingTot=isset($_POST["ingTot"])? limpiarCadena($_POST["ingTot"]):"";

//Apoyos
	$aphFam=isset($_POST["aphFam"])? limpiarCadena($_POST["aphFam"]):"";
	$aphFamMon=isset($_POST["aphFamMon"])? limpiarCadena($_POST["aphFamMon"]):"";
	$aphFamMonA=isset($_POST["aphFamMonA"])? limpiarCadena($_POST["aphFamMonA"]):"";

//ALIMENTOS
	$apcAli=isset($_POST["apcAli"])? limpiarCadena($_POST["apcAli"]):"";
	$apcAliMon=isset($_POST["apcAliMon"])? limpiarCadena($_POST["apcAliMon"]):"";
	$apcAliMonA=isset($_POST["apcAliMonA"])? limpiarCadena($_POST["apcAliMonA"]):"";

//MUNICIPAL COMEDOR
	$apmAli=isset($_POST["apmAli"])? limpiarCadena($_POST["apmAli"]):"";

//IGLESIA ALIMENTOS
	$apiAli=isset($_POST["apiAli"])? limpiarCadena($_POST["apiAli"]):"";

//RENTA GARANTIZADA
	$apgRen=isset($_POST["apgRen"])? limpiarCadena($_POST["apgRen"]):"";
	$apgRenMon=isset($_POST["apgRenMon"])? limpiarCadena($_POST["apgRenMon"]):"";
	$apgRenMonA=isset($_POST["apgRenMonA"])? limpiarCadena($_POST["apgRenMonA"]):"";

//ALQUILER
	$apgAlq=isset($_POST["apgAlq"])? limpiarCadena($_POST["apgAlq"]):"";
	$apgAlqMon=isset($_POST["apgAlqMon"])? limpiarCadena($_POST["apgAlqMon"]):"";
	$apgAlqMonA=isset($_POST["apgAlqMonA"])? limpiarCadena($_POST["apgAlqMonA"]):"";

//SUMINISTROS
	$apgSum=isset($_POST["apgSum"])? limpiarCadena($_POST["apgSum"]):"";
	$apgSumMon=isset($_POST["apgSumMon"])? limpiarCadena($_POST["apgSumMon"]):"";
	$apgSumMonA=isset($_POST["apgSumMonA"])? limpiarCadena($_POST["apgSumMonA"]):"";

//MINUSVALIA
	$apgMin=isset($_POST["apgMin"])? limpiarCadena($_POST["apgMin"]):"";
	$apgMinMon=isset($_POST["apgMinMon"])? limpiarCadena($_POST["apgMinMon"]):"";
	$apgMinMonA=isset($_POST["apgMinMonA"])? limpiarCadena($_POST["apgMinMonA"]):"";

//FAM NUMEROSA
	$apgFam=isset($_POST["apgFam"])? limpiarCadena($_POST["apgFam"]):"";
	$apgFamMon=isset($_POST["apgFamMon"])? limpiarCadena($_POST["apgFamMon"]):"";
	$apgFamMonA=isset($_POST["apgFamMonA"])? limpiarCadena($_POST["apgFamMonA"]):"";

//Dependencia
	$apgDep=isset($_POST["apgDep"])? limpiarCadena($_POST["apgDep"]):"";
	$apgDepMon=isset($_POST["apgDepMon"])? limpiarCadena($_POST["apgDepMon"]):"";
	$apgDepMonA=isset($_POST["apgDepMonA"])? limpiarCadena($_POST["apgDepMonA"]):"";

//INEM
	$apnDes=isset($_POST["apnDes"])? limpiarCadena($_POST["apnDes"]):"";
	$apnDesMon=isset($_POST["apnDesMon"])? limpiarCadena($_POST["apnDesMon"]):"";
	$apnDesMonA=isset($_POST["apnDesMonA"])? limpiarCadena($_POST["apnDesMonA"]):"";

//AYUDA FAMILIAR
	$apnAyu=isset($_POST["apnAyu"])? limpiarCadena($_POST["apnAyu"]):"";
	$apnAyuMon=isset($_POST["apnAyuMon"])? limpiarCadena($_POST["apnAyuMon"]):"";
	$apnAyuMonA=isset($_POST["apnAyuMonA"])? limpiarCadena($_POST["apnAyuMonA"]):"";

//RAI
	$apnRai=isset($_POST["apnRai"])? limpiarCadena($_POST["apnRai"]):"";
	$apnRaiMon=isset($_POST["apnRaiMon"])? limpiarCadena($_POST["apnRaiMon"]):"";
	$apnRaiMonA=isset($_POST["apnRaiMonA"])? limpiarCadena($_POST["apnRaiMonA"]):"";

//SEGURIDAD SOCIAL/FAM NUM
	$apsFam=isset($_POST["apsFam"])? limpiarCadena($_POST["apsFam"]):"";
	$apsFamMon=isset($_POST["apsFamMon"])? limpiarCadena($_POST["apsFamMon"]):"";
	$apsFamMonA=isset($_POST["apsFamMonA"])? limpiarCadena($_POST["apsFamMonA"]):"";

//MINUSVALIA
	$apsMin=isset($_POST["apsMin"])? limpiarCadena($_POST["apsMin"]):"";
	$apsMinMon=isset($_POST["apsMinMon"])? limpiarCadena($_POST["apsMinMon"]):"";
	$apsMinMonA=isset($_POST["apsMinMonA"])? limpiarCadena($_POST["apsMinMonA"]):"";

//TRANSPORTE
	$apTra=isset($_POST["apTra"])? limpiarCadena($_POST["apTra"]):"";

// 	nuevos
	$afiPais=isset($_POST["afiPais"])? limpiarCadena($_POST["afiPais"]):"";						// 40
	$afiProfesion=isset($_POST["afiProfesion"])? limpiarCadena($_POST["afiProfesion"]):"";		// 41
	$afiObjetivo=isset($_POST["afiObjetivo"])? limpiarCadena($_POST["afiObjetivo"]):"";		// 41

	

switch ($_GET["op"]){
	
	case 'guardaryeditar':
		if (empty($id_afiliado)) {				/* si el afiliado esta vacio lo damos de Alta */

			$afiNom = mb_strtoupper($afiNom);
			$apPat = mb_strtoupper($apPat);
			$apMat = mb_strtoupper($apMat);

			$numId = mb_strtoupper($numId);
			$afiMai = mb_strtoupper($afiMai);

			$cal = mb_strtoupper($cal);
			$esc = mb_strtoupper($esc);
			$pta = mb_strtoupper($pta);
			$pob = mb_strtoupper($pob);
		
			$des = mb_strtoupper($des);				// DESAHUCIO 7 AFILIADO 34
			$desNot = mb_strtoupper($desNot);		// DESAHUCIO 6

			$afiProfesion = mb_strtoupper($afiProfesion);
			$afiObjetivo = mb_strtoupper($afiObjetivo);

			$rspta=$afiliados->insertar($idInt,$tipoAlta,
								$fecAlt,$mieDes,
								$afiNom,$apPat,$apMat,
								$afiId,$numId,
								$sex,$eCiv,$circ,$emp,$afiEsc,$afiEst,
								$afiTel,$afiCel,$afiMai,
								$extSit,$indSit,$monIns,$monMes,$monCon,$monTot,
								
								$cal,$esc,$pis,$pta,$pob,$cod,
								$vivAct,$vivCon,$vivPos,$vivApo,$vivBan,
								$des,$fecDes,$desNot,

								$abo,$serS,$mesE,
								$labSit,$mesAlt,$anoAlt, 
								$afiPais, $afiProfesion, $afiObjetivo
								);
			
				// ALTA DESAHUCIO
			
			$rsptaD=0;

			if ( $rspta !== 0 ) {		
				// sino graba afialiado, tampoco tiene que grabar desahucio

				if ( $des =="NO" ) {
					/* if ( $des !=="" ) { */
					/* } */
					
					// En caso de No haber desahucio grabo una fila ficticia 
					// porque siembre debe haber como mínimo una fila desahucio
					// por cada afiliado. Porque en otro caso,
					// el SELECT de lectura, no funcionará.

					$fecDes = "1999-12-31";			// FECHA ficticia
					$desHora = "23:59";				// HORA ficticia
					$desNot = "NO HAY DESAHUCIO";	// NOTA ficticia
				}

				$rsptaD = $afiliados->desaP($rspta, $idInt, $fecDes, $desHora, $desNot, $des,
							$desDemanda, $desJuzgado, $desNumJuzgado, $desPobJuzgado);
				//echo ("Grabado el desahucio= " .$des ." Hora: " .$desHora ."<br>");

			}
			
			//ABOGADO
			$aboN = mb_strtoupper($aboN);
			$aboNot = mb_strtoupper($aboNot);

			$rsptaA=0;
			$rsptaA=$afiliados->abogA($rspta,$aboN,$aboT,$aboNot);
			
			//SERVICIO SOCIAL
			$nomSer = mb_strtoupper($nomSer);
			$notSer = mb_strtoupper($notSer);

			$rsptaS=0;
			$rsptaS=$afiliados->serS($rspta,$nomSer,$telSer,$notSer);
			
			//MESA DE SERVICIO
			$nomMes = mb_strtoupper($nomMes);
			$notMes = mb_strtoupper($notMes);

			$rsptaE=0;
			$rsptaE=$afiliados->mesE($rspta,$nomMes,$telMes,$notMes);
			
			//PROBLEMAS
			$rsptaP1=0;
			if ($proMal=='si' || $proMal=='SI' ) {
				$prob='MALTRATO';
				$rsptaP1=$afiliados->proA($rspta,$prob);
			}

			$rsptaP2=0;
			if ($proDes=='si' || $proDes=='SI') {
				$prob='DESEMPLEO';
				$rsptaP2=$afiliados->proA($rspta,$prob);
			}
			
			$rsptaP3=0;
			if ($proInc=='si' || $proInc=='SI') {
				$prob='INCAPACIDAD';
				$rsptaP3=$afiliados->proA($rspta,$prob);
			}
			
			//SOLVENCIA
			$rsptaI=0;
			$rsptaI=$afiliados->ingresos($rspta,$ingMen,$cob,$ingAnu,$ingTot);
			
			//APOYOS
			$rsptaAp=0;
			$rsptaAp2=0;
			$rsptaAp3=0;
			$rsptaAp4=0;
			$rsptaAp5=0;
			$rsptaAp6=0;
			$rsptaAp7=0;
			$rsptaAp8=0;
			$rsptaAp9=0;
			$rsptaAp10=0;
			$rsptaAp11=0;
			$rsptaAp12=0;
			$rsptaAp13=0;
			$rsptaAp14=0;
			$rsptaAp15=0;
			$rsptaAp16=0;

			if ($aphFam!=='no') {
				$apoyo='HacFamNum';
				$rsptaAp=$afiliados->apoyos($rspta,$aphFam,$aphFamMon,$aphFamMonA,$apoyo);

			}
			if ($apcAli!=='no') {
				$apoyo='CarAli';
				$rsptaAp2=$afiliados->apoyos($rspta,$apcAli,$apcAliMon,$apcAliMonA,$apoyo);

			}
			if ($apmAli!=='no') {
				$apoyo='MunCom';
				$rsptaAp3=$afiliados->apoyos($rspta,$apmAli,'0','0',$apoyo);

			}
			if ($apiAli!=='no') {
				$apoyo='IglAli';
				$rsptaAp4=$afiliados->apoyos($rspta,$apiAli,'0','0',$apoyo);

			}
			if ($apgRen!=='no') {
				$apoyo='GenRen';
				$rsptaAp5=$afiliados->apoyos($rspta,$apgRen,$apgRenMon,$apgRenMonA,$apoyo);

			}
			if ($apgAlq!=='no') {
				$apoyo='GenAlq';
				$rsptaAp6=$afiliados->apoyos($rspta,$apgAlq,$apgAlqMon,$apgAlqMonA,$apoyo);

			}
			if ($apgSum!=='no') {
				$apoyo='GenSum';
				$rsptaAp7=$afiliados->apoyos($rspta,$apgSum,$apgSumMon,$apgSumMonA,$apoyo);

			}
			if ($apgMin!=='no') {
				$apoyo='GenMin';
				$rsptaAp8=$afiliados->apoyos($rspta,$apgMin,$apgMinMon,$apgMinMonA,$apoyo);

			}
			if ($apgFam!=='no') {
				$apoyo='GenFamNum';
				$rsptaAp9=$afiliados->apoyos($rspta,$apgFam,$apgFamMon,$apgFamMonA,$apoyo);

			}
			if ($apgDep!=='no') {
				$apoyo='GenDep';
				$rsptaAp10=$afiliados->apoyos($rspta,$apgDep,$apgDepMon,$apgDepMonA,$apoyo);

			}
			if ($apnDes!=='no') {
				$apoyo='IneDes';
				$rsptaAp11=$afiliados->apoyos($rspta,$apnDes,$apnDesMon,$apnDesMonA,$apoyo);

			}
			if ($apnAyu!=='no') {
				$apoyo='IneAyu';
				$rsptaAp12=$afiliados->apoyos($rspta,$apnAyu,$apnAyuMon,$apnAyuMonA,$apoyo);

			}
			if ($apnRai!=='no') {
				$apoyo='IneRai';
				$rsptaAp13=$afiliados->apoyos($rspta,$apnRai,$apnRaiMon,$apnRaiMonA,$apoyo);

			}
			if ($apsFam!=='no') {
				$apoyo='SegFamNum';
				$rsptaAp14=$afiliados->apoyos($rspta,$apsFam,$apsFamMon,$apsFamMonA,$apoyo);

			}
			if ($apsMin!=='no') {
				$apoyo='SegMin';
				$rsptaAp15=$afiliados->apoyos($rspta,$apsMin,$apsMinMon,$apsMinMonA,$apoyo);

			}
			if ($apTra!=='no') {
				$apoyo='SegTra';
				$rsptaAp16=$afiliados->apoyos($rspta,$apTra,'0','0',$apoyo);

			}

			$rsptaDoc = "Documento No guardado";

			/*			
			if ($_FILES["doctos"]["error"]>0) {
				$rsptaDoc='No se guardó ningún documento';
			} else {
				$permitidos = array("application/pdf","image/png");
				$limite_kb=200;

				if (in_array($_FILES["doctos"]["type"],$permitidos) && $_FILES["archivo"]["size"] <= $limite_kb * 1024) {
					
					$ruta = 'files/'.$id_insert.'/';
					$archivo = $ruta.$_FILES["archivo"]["name"];

					if(!files_exists($ruta)){
						mkdir($ruta);
					}
						if (!file_exists($archivo)) {
							$resultado= @move_uploaded_file($_FILES["archivo"]["tmp_name"], $archivo);
							
							if ($resultado) {
								echo "Archivo Guardado";
							}else{
								echo "Error al guardar el archivo";
							}
						}
						else{
						echo "Este archivo ya existe";
						}
				}else{
						echo "Archivo no permitido o excede el tamaño";
				}
				*/


				/* "<br> ( $id_afiliado ) <h3> Afiliado (no. $idInt ) $afiNom <br> */

			echo $rspta ? "( $rspta ) <br>
					<h3>Registrado el Afiliado= $idInt <br>
					Nombre: $afiNom  $apPat  $apMat </h3><br>
					con el Desahucio= $rsptaD <br>
					y el Abogado= $rsptaA <br>
					y el Servicio Social= $rsptaS <br>
					y la Mesa de Emergencia= $rsptaE <br>
					y Problemas= $rsptaP1 $rsptaP2 $rsptaP3 <br>
					y Solvencia= $rsptaI <br>
					y Apoyos= $rsptaAp $rsptaAp2 $rsptaAp3 $rsptaAp4 $rsptaAp5 $rsptaAp6 $rsptaAp7 $rsptaAp8 
					$rsptaAp9 $rsptaAp10 $rsptaAp11 $rsptaAp12 $rsptaAp13 $rsptaAp14 $rsptaAp15 $rsptaAp16" 
					: 
					"Número de afiliado= $rspta / $idInt <br>
					 Desahucio= $rsptaD <br>
					 <b> No se registró por algún error.  $rsptaDoc </b>";
		}

		else {		// ACTUALIZAR AFILIADOS

			$afiNom = mb_strtoupper($afiNom);
			$apPat = mb_strtoupper($apPat);
			$apMat = mb_strtoupper($apMat);
			$numId = mb_strtoupper($numId);
			$afiMai = mb_strtoupper($afiMai);

			$cal = mb_strtoupper($cal);
			$esc = mb_strtoupper($esc);
			$pta = mb_strtoupper($pta);
			$pob = mb_strtoupper($pob);

			$des = mb_strtoupper($des);				// DESAHUCIO 7 - AFILIADO 33
			$desNot = mb_strtoupper($desNot);		// DESAHUCIO 6

			$afiProfesion = mb_strtoupper($afiProfesion);
			$afiObjetivo = mb_strtoupper($afiObjetivo);



			$rspta=$afiliados->editar($id_afiliado,$idInt,$tipoAlta,
						$fecAlt,$mieDes,
						$afiNom,$apPat,$apMat,$afiId,$numId,
						$sex,$eCiv,$circ,$emp,$afiEsc,$afiEst,$afiTel,$afiCel,$afiMai,
						$extSit,$indSit,$monTot,$cal,$esc,$pis,$pta,$pob,$cod,
						$vivAct,$vivCon,$vivPos,$vivApo,$vivBan,
						$des,
						$abo,$serS,$mesE,$labSit, 
						$afiPais, $afiProfesion, $afiObjetivo
						);


				// ACTUALIZA DESAHUCIO

			$rsptaD=0;


			if ( $rspta!== 0 ) {		
				// sino graba afialiado tampoco tiene que grabar desahucio

				if ( $des !=="NO" ) {
					if ( $des !=="" ) {
						
						$rspta = $id_afiliado; 
						//echo "Actualizo Afliado no.= $id_afiliado";
						$rsptaD=$afiliados->desaP($rspta, $idInt, $fecDes, $desHora, $desNot, $des,
												$desDemanda, $desJuzgado, $desNumJuzgado, $desPobJuzgado);
						// echo ("Grabado el desahucio= " .$des ." Hora: " .$desHora ."<br>");
					}
				}
			}
			
			
				// ACTUALIZA ABOGADO

			$rsptaA=0;
			if ($abo=='si') {
				$rsptaA=$afiliados->abogAUp($id_afiliado,$aboN,$aboT,$aboNot);
			}
			
			//SERVICIO SOCIAL
			$rsptaS=0;
			if ($serS=='si') {
				$rsptaS=$afiliados->serSUp($id_afiliado,$nomSer,$telSer,$notSer);
			}
			
			//MESA DE SERVICIO
			$rsptaE=0;
			if ($mesE=='si') {
				$rsptaE=$afiliados->mesEUp($id_afiliado,$nomMes,$telMes,$notMes);
			}
			
			/*//SOLVENCIA
			$rsptaI=0;
			$rsptaI=$afiliados->ingresosUp($rspta,$ingMen,$cob,$ingAnu,$ingTot);*/
			echo $rspta ? "<br> ( $id_afiliado ) <br>
							<h3> Afiliado (no. $idInt ) <br>
							Nombre: $afiNom  $apPat  $apMat <br><br>
							Actualizado correctamente </h3>" 
						: "<br><b> Afiliado no $id_afiliado / $idInt , no se actualizó el afiliado </b>";
		}

	break;



	case 'desactivar':
		$rspta=$afiliados->desactivar($id_afiliado);
		echo $rspta ? "Egresos desactivado exitósamente" : "No se desactivó el egresos";
	break;


	case 'activar':
		$rspta=$afiliados->activar($id_afiliado);
		echo $rspta ? "El egresos se activó correctamente" : "El egresos no se activó";
	break;


		// Muestro el afiliado seleccionado de la lista 'LISTAR->AJAX'
		// Hago lectura de Afiliados - Desahucios...

	case 'mostrar':
		$rspta=$afiliados->mostrar($id_afiliado);		// VOY A MODELOS

		//Codificar el resultado utilizando json
		echo json_encode($rspta);
	
	break;



		//Con la función listar consultas todos los registros de la tabla, en este caso promotores AGL

	case 'listar':
		// metodo del objeto afiliados
		$rspta=$afiliados->listar();

		//Declaro array para almacenar registros
		$data= Array();

		while ($reg=$rspta->fetch_object()){
			
				$data[]=array(
					
				"0"=>($reg->condicion)?

						// <div class="btn-group"> antes estaba los botones unidos, con -tollbar- se separan
						// <div class="btn-toolbar">
					'<div class="btn-group">

							<!-- baja -->

						<button class="btn-xs btn-danger" onclick="desactivar('.$reg->id_afiliado.')">
						<i class="fa fa-close"></i></button>'.'

							<!-- edita -->

						<button class="btn-xs btn-warning" onclick="mostrar('.$reg->id_afiliado.')">
						<i class="fa fa-edit"></i></button>':'
							
							<!-- volver a activar o volver a dar baja -->

						<button class="btn-xs btn-primary" onclick="activar('.$reg->id_afiliado.')">
						<i class="fa fa-check"></i></button>
					</div>'		
					,

 				"1"=>($reg->condicion)?
					'
				  		<!-- Cesión de datos -->
					 <div class="btn-group">
				  		<a target="_blank" href="../reportes/cesDat.php?idE='.$reg->id_afiliado.'">
						<button class="btn-xs btn-primary style:"font-size:5px">D</i></button></a>'.'
					
						<!-- Confidencialidad de datos -->
						<a target="_blank" href="../reportes/claCon.php?idE='.$reg->id_afiliado.'">
						<button class="btn-xs bg-purple style:"font-size:5px">C</button></a>':'
					</div>'
					,
				"2"=>$reg->idInt,
				"3"=>$reg->nombre . " " . $reg->apPat . " " . $reg->apMat,
				"4"=>$reg->apPat,
				"5"=>$reg->apMat,
				"6"=>$reg->tipoAlta,
				"7"=>$reg->identificacion .": " . $reg->numId,
				"8"=>$reg->numId,								// por ahora oculto en columna afiliados
				"9"=>$reg->estudiante,
				"10"=>$reg->telefono ." - " .$reg->celular,
				"11"=>$reg->mail,
				"12"=>$reg->saldo,
				"13"=>$reg->calle .", " .$reg->escalera ."&nbsp;" ."&nbsp;" .$reg->piso ."-" .$reg->puerta ." / " .$reg->poblacion,
				"14"=>$reg->escalera,
				"15"=>$reg->piso,
				"16"=>$reg->puerta,
				"17"=>$reg->poblacion,
				"18"=>$reg->cpostal,
				"19"=>$reg->banco,
				"20"=>($reg->condicion)?'<span class="label bg-green">Activo</span>':
 				'<span class="label bg-red">Baja</span>');
		}
		$results = array(
			"sEcho"=>1, 					//información para el datatables
			"iTotalRecords"=>count($data), 	//enviamos el total registros al datatable
			"iTotalDisplayRecords"=>count($data), //enviamos el total de registros a visualizar
			"aaData"=>$data);

			echo json_encode($results);
	break;
    
	default;
        echo 'Por favor haga una nueva selección...';
    break;
}

?>