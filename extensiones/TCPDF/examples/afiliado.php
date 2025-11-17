<?php
    //============================================================+
    // File name   : example_048.php
    // Begin       : 2021-02-21
    // Last Update : 2021-02-21
    //
    //============================================================+

    // 1 GLOBAL //////////////
    // require_once "global.php";

    //Ip de la pc servidor de base de datos
    define("DB_HOST","127.0.0.1");

    //Usuario de la base de datos
    define("DB_USERNAME","root");

    //Contraseña del usuario
    define("DB_PASSWORD","");

    //Nombre de la base de datos
    define("DB_NAME","dbpac");

    //Definición de codificación de caracteres
    define("DB_ENCODE","utf8");

    //Constante con el nombre del proyecto
    define("PRO_NOMBRE","HDenim");


    //============================================================+
    // Clase
    //============================================================+

    class imprimirAfiliado {
        public $codigo;

        public function traerImpresionAfiliado() {

            // 2 CONEXIóN
            // require "../../../config/conexion.php"; 

            global $conexion;

            $conexion = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
            mysqli_query($conexion, 'SET_NAMES"' .DB_ENCODE. '"');

            //Si existe un posible error en la conexión lo mostramos
            
            if (mysqli_connect_errno())
            {
                printf("Falló conexión a la base de datos: %s\n", mysqli_connect_error());
                exit();
            }

            // id_Afiliado
            $id_afiliado = $this->codigo;


                // Traemos la información del Afiliado

            $sql="SELECT *, afiliados.nombre AS nomAfi,
                            afiliados.telefono AS afiTel, 
                            
                            DATE_FORMAT(afiliados.fechaAlta,'%y %m %d') AS FECHA01,
                            DATE_FORMAT(afiliados.mieDes,'%d %m %y') AS FECHA02,

                            abogados.nombre AS nomAbo, 
                            abogados.telefono AS telAbo, 
                            abogados.notas AS notAbo, 
                            
                            servicios.nombre AS nomSer, 
                            servicios.telefono AS telSer, 
                            servicios.notas AS notSer, 
                            
                            mesas.nombre AS nomMes, 
                            mesas.telefono AS telMes, 
                            mesas.notas AS notMes,
                            
                            desahucios.fecha AS desFecP,
                            desahucios.notas AS desNot,
                            desahucios.fechaReg AS desFecR,
                            desahucios.des_status AS desStat,
                            desahucios.condicion AS desCon

                FROM afiliados 
                LEFT JOIN abogados ON afiliados.id_afiliado = abogados.id_afiliado 
                LEFT JOIN servicios ON afiliados.id_afiliado = servicios.id_afiliado 
                LEFT JOIN mesas ON afiliados.id_afiliado = mesas.id_afiliado 
                LEFT JOIN solvencia ON afiliados.id_afiliado = solvencia.id_afiliado 
                LEFT JOIN desahucios ON afiliados.idInt = desahucios.id_afiliado 

                WHERE afiliados.id_afiliado='$id_afiliado'";

                $query = $conexion->query($sql);
                $row = $query->fetch_assoc();

                // Afiliados    100
                // Abogados     200
                // Servicios    300
                // Mesas        400 
                // Solvencia    500
                // Apoyos       600
                // Cuotas       700
                // Deshaucios   800
                // Problemas    900
                // Servicios    A00
                // Usuarios     B00 
                // Usu Permiso  C00

            $v101 = $row["idInt"];		        // 01 identif. Afiliado
            $v102 = $row["idInt"];		        // 02 Num de Afiliado
            $v103 = $row["tipoAlta"];			// 03 Tipo Alta (R o C)
            
            $v104 = $row["fechaAlta"];			// 04 Fecha de alta (última fecha)
            $v105 = $row["mieDes"];	        	// 05 Miembro desde

            $v106 = $row["nomAfi"];			   	// 06 Nombre
            $v107 = $row["apPat"];			    // 07 Apellido Paterno
            $v108 = $row["apMat"];			    // 08 Apellido Materno
            $v109 = $row["identificacion"];	    // 09 Tipo de Indentificación
            $v110 = $row["numId"];			    // 10 Número de Indentificación
            $v111 = $row["sexo"];			   	// 11 Sexo
            $v112 = $row["circulo"];			// 12 Circulo Familiar
            
            $v113 = $row["edoCivil"];			// 13 Estado Civil
            $v114 = $row["empadronado"];		// 14 Padrón
            $v115 = $row["escolaridad"];		// 15 Escolaridad
            $v116 = $row["estudiante"];			// 16 Estudiante
            
            // $v117 = $row["telefono"];			// 17 Teléfono
            $v117= $row["afiTel"];
            
            $v118 = $row["celular"];			// 18 Móvil
            $v119 = $row["mail"];				// 19 Email
            
            $v120 = $row["situacion"];			// 20 Situación
            $v121 = $row["indoSit"];            // 21 Indocumentado (solo si esta indocumentado)
            $v122 = $row["saldo"];              // 22 saldo

            $v123 = $row["calle"];              // 23 calle
            $v124 = $row["escalera"];           // 24 escalera
            $v125 = $row["piso"];               // 25 piso
            $v126 = $row["puerta"];             // 26 puerta
            $v127 = $row["poblacion"];          // 27 población
            $v128 = $row["cpostal"];            // 28 cpostal
            
            $v129 = $row["reside"];             // 29 reside?
            $v130 = $row["condiciones"];        // 30 condiciones
            $v131 = $row["posesion"];           // 31 posesion
            $v132 = $row["apoderado"];          // 32 apoderado
            $v133 = $row["banco"];              // 33 banco

            $v134 = $row["desahucio"];          // 34 deshaucio
            $v135 = $row["abogado"];            // 35 abogado
            $v136 = $row["servicios"];          // 36 servicios
            $v137 = $row["mesas"];              // 37 mesa Emergencia otorgada?
            $v138 = $row["empleo"];             // 38 Situación laboral

            $v139 = $row["condicion"];          // 42 condición

            $v1039 = $row["afi_Pais"];          // x39 Nacionalidad
            $v1040 = $row["afi_Profesion"];     // x40 Profesion
            $v1041 = $row["afi_Objetivo"];      // x41 Objetivo



            // Solvencia - Ingresos   500

            $v501 = $row["id_ingresos"];        // 01 Id Ingresos
            $v502 = $row["empleo"];             // 02 Situación laboral  138
            $v503 = $row["ingMens"];            // 03 Ingreso Mensual
            $v504 = $row["cobros"];             // 04 Cobros
            $v505 = $row["ingAnual"];           // 05 Ing anual
            $v506 = $row["ingTotal"];           // 06 Ing total

            // Mesa   400

            $v401 = $row["id_mesas"];            // 01 id mesa Emergencia
            $v402 = $row["mesas"];               // 02 mesa Emergencia otorgada?  137
            $v403 = $row["nomMes"];              // 03 mesa Nombre
            $v404 = $row["telMes"];              // 04 mesa Telef
            $v405 = $row["notMes"];              // 05 mesa Notas

            // abogado 200

            $v201 = $row["id_abogado"];         // 01 id bogado  -135
            $v202 = $row["id_afiliado"];        // 02 id afiliado
            $v203 = $row["nomAbo"];             // 03 nombre abogado
            $v204 = $row["telAbo"];             // 04 telfon abogado
            $v205 = $row["notAbo"];             // 05 notas abogado
            $v206 = $row["condicion"];          // 06 condi abogado

            // servicios sociales 300

            $v301 = $row["id_servicios"];       // 01 id s.soc  - 136
            $v302 = $row["id_afiliado"];        // 02 id s.soc
            $v303 = $row["nomSer"];             // 03 nombre s.soc
            $v304 = $row["telSer"];             // 04 telfon s.soc
            $v305 = $row["notSer"];             // 05 notas s.soc
            $v306 = $row["condicion"];          // 06 condi s.soc

            // Deshaucios 800

            $v801 = $row["id_desahucio"];       // 01 id desahucio  - 134
            $v802 = $row["id_afiliado"];        // 02 id afiliado
            $v803 = $row["desFecP"];            // 03 fecha prevista desahucio
            $v804 = $row["desNot"];             // 04 notas desahucio 
            $v805 = $row["desFecR"];            // 05 fecha registro
            $v806 = $row["desStat"];            // 06 Status (programado - ejecutado ..)
            $v807 = $row["desCon"];             // 07 condi desahucio


            // RECOJO LAS VARIABLES ENVIADAS DESDE 'afiliados.js'
            //
            /* datos personales     / extranjeria   / vivienda
            * deshaucio            / abogado       / servicios sociales             
            * mesa de emergencia   / problemas     / ingresos  
            * apoyos recibidos     / generalitat      / inem
            * seguridad social  
            */


            // --- para borrar ------------------------------------------------- 
            //        global $valorCodigo;
            //        global $valorNumAfil;		// 01 Num de Afiliado
            //        global $valorTipAlta;			// 02 Tipo Alta (R o C)
            // --- para borrar ------------------------------------------------- 


            // DATOS PERSONALES y vivienda
            // ---------------------------
            $valorCodigo = $_GET["codigo"];				// 01 Codigo Interno Afiliado 101

                //$v101 = $row["idInt"];		        // 01 identif. Afiliado
                //$v102 = $row["idInt"];		        // 02 Num de Afiliado
                //$v103 = $row["tipoAlta"];			// 03 Tipo Alta (R o C)
                //$v104 = $row["fechaAlta"];			// 04 Fecha de alta (última fecha)
                //$v105 = $row["mieDes"];	        	// 05 Miembro desde

            if ($v103 == 'R') {
                $v103 = 'REGULAR';
                } elseif ($v103 == 'C'){
                $v103 = 'CONSULTA';
            }

            $v104 = strftime("%d-%m-%y", strtotime($v104));;
            $v105 = strftime("%d-%m-%y", strtotime($v105));;

            /*
            $v106 = $row["nomAfi"];			   	// 06 Nombre
            $v107 = $row["apPat"];			    // 07 Apellido Paterno
            $v108 = $row["apMat"];			    // 08 Apellido Materno
            $v109 = $row["identificacion"];	    // 09 Tipo de Indentificación
            $v110 = $row["numId"];			    // 10 Número de Indentificación
            $v111 = $row["sexo"];			   	// 11 Sexo
            $v112 = $row["circulo"];			// 12 Circulo Familiar
            */

            if ($v111 == 'm') {
                $v111 = 'MASCULINO';
            } elseif ($v111 == 'f'){
                    $v111 = 'FEMENINO';
            }

            /*
            $v113 = $row["edoCivil"];			// 13 Estado Civil
            $v114 = $row["empadronado"];		// 14 Padrón
            $v115 = $row["escolaridad"];		// 15 Escolaridad
            $v116 = $row["estudiante"];			// 16 Estudiante
            $v117 = $row["telefono"];			// 17 Teléfono
            $v118 = $row["celular"];			// 18 Móvil
            $v119 = $row["mail"];				// 19 Email

            $v122 = $row["saldo"];              // 22 saldo
            */

            if ($v113 == 'cas') {
                $v113 = 'CASADO/A';
                } elseif ($v113 == 'sol'){
                        $v113 = 'SOLTERO/A';
                } elseif ($v113 == 'div'){
                        $v113 = 'DIVORCIADO/A';
                } elseif ($v113 == 'viu'){
                        $v113 = 'VIUDO/A';
                } elseif ($v113 == 'par'){
                        $v113 = 'PAREJA HECHO';
            }
            if ($v115 == 'nul') {
                $v115 = 'NULA';
                } elseif ($v115 == 'pri'){
                        $v115 = 'PRIMARIA';
                } elseif ($v115 == 'sec'){
                        $v115 = 'SECUNDARIO';
                } elseif ($v115 == 'bac'){
                        $v115 = 'BACHILLER';
                } elseif ($v115 == 'uni'){
                        $v115 = 'UNIVERSIDAD';
                } elseif ($v115 == 'Pos'){
                        $v115 = 'POSTGRADO';
            }

            /*
            $v123 = $row["calle"];              // 23 calle
            $v124 = $row["escalera"];           // 24 escalera
            $v125 = $row["piso"];               // 25 piso
            $v126 = $row["puerta"];             // 26 puerta
            $v127 = $row["poblacion"];          // 27 población
            $v128 = $row["cpostal"];            // 28 cpostal


            $v129 = $row["reside"];             // 29 reside?
            $v130 = $row["condiciones"];        // 30 condiciones
            $v131 = $row["posesion"];           // 31 posesion
            $v132 = $row["apoderado"];          // 32 apoderado
            $v133 = $row["banco"];              // 33 banco
            */

            if ($v130 == 'mal') {
                $v130 = 'MALAS';
            }elseif ($v130 == 'bue') {
                $v130 = 'BUENAS';
            }

            if ($v131 == 'hip') {
                $v131 = 'HIPOTECA';
            }elseif ($v131 == 'alq') {
                    $v131 = 'ALQUILER';
            }elseif ($v131 == 'pre') {
                    $v131 = 'PRECARIO';
            }

            if ($v132 == 'ban') {
                $v132 = 'BANCO';
            }elseif ($v132 == 'pri') {
                    $v132 = 'PRIVADO';
            }elseif ($v132 == 'soc') {
                    $v132 = 'SOCIAL';
            }

            //
            //--------------------------- Extranjería y Situación
            /*
            $v120 = $row["situacion"];			// 20 Situación
            $v121 = $row["indoSit"];            // 21 Indocumentado (solo si esta indocumentado)
            */
            if ($v120 == 'ord') {
                $v120 = 'EN ORDEN';
            }elseif ($v120 == 'ind') {
                    $v120 = 'INDOCUMENTADO';
            }

            if ($v121 == 'indPer') {
                $v121 = 'PERDIDA';
            }

            //
            // ----------------------   CUOTAS
            //
            //$vCuotaIns = $_GET["v311"];				// 311 Cuotas Inscripción
            $vCuotaPri =$_GET["v32"];					// 32 Primer mes
            $vCuotaCon =$_GET["v33"];					// 33 Consulta
            $vCuotaTot = $_GET["v34"];					// 34 Total a pagar

            //
            // -----------------  Deshaucios 800
            //
            /*
            $v801 = $row["id_desahucio"];       // 01 id desahucio  - 134
            $v802 = $row["id_afiliado"];        // 02 id afiliado
            $v803 = $row["desFecP"];            // 03 fecha prevista desahucio
            $v804 = $row["desNot"];             // 04 notas desahucio 
            $v805 = $row["desFecR"];            // 05 fecha registro
            $v806 = $row["desStat"];            // 06 Status (programado - ejecutado ..)
            $v807 = $row["desCon"];             // 07 condi desahucio
            */

            if ($v134 === "prog") {
                $v134 = "PROGRAMADO";
            }

            if (empty($v803)) {
                $v803 = "";
            }else {
                $v803 = strftime("%d-%m-%Y", strtotime($v803));;
            }

            if ($v804 === "undefined") {
                $v804 = "";
            }else {
                $v804 = substr($v804, 0, 16);  
            }

            if (empty($v805)) {
                $v805 = "";
            }else {
                $v805 = strftime("%d-%m-%Y", strtotime($v805));;
            }

            //
            // --------------------------  Abogado
            //
            /*
            $v201 = $row["id_abogado"];         // 01 id bogado  -135
            $v202 = $row["id_afiliado"];        // 02 id afiliado
            $v203 = $row["nomAbo"];             // 03 nombre abogado
            $v204 = $row["telAbo"];             // 04 telfon abogado
            $v205 = $row["notAbo"];             // 05 notas abogado
            $v206 = $row["condicion"];          // 06 condi abogado
            */
            if ($v205 === "null") {
                $v205 = "";
            }else{
                $v205 = substr($v205, 0, 16);  
            }



            //
            // ----------------------  Servicios sociales
            //
            /*
            $v301 = $row["id_servicios"];       // 01 id s.soc  - 136
            $v302 = $row["id_afiliado"];        // 02 id s.soc
            $v303 = $row["nomSer"];             // 03 nombre s.soc
            $v304 = $row["telSer"];             // 04 telfon s.soc
            $v305 = $row["notSer"];             // 05 notas s.soc
            $v306 = $row["condicion"];          // 06 condi s.soc
            */
            if ($v305 === "null") {
                $v305 = "";
            }else{
                $v305 = substr($v305, 0, 16);  
            }



            // ------------------ Mesa de emergencia
            //
            /*
            $v401 = $row["id_mesas"];            // 01 id mesa Emergencia
            $v402 = $row["mesas"];               // 02 mesa Emergencia otorgada?  137
            $v403 = $row["nomMes"];              // 03 mesa Nombre
            $v404 = $row["telMes"];              // 04 mesa Telef
            $v405 = $row["notMes"];              // 05 mesa Notas
            */
            if ($v403 === "null") {
                $v403 = "";
            }

            if ($v404 === "null") {
                $v404 = "";
            }

            if ($v405 === "null") {
                $v405 = "";
            }else{
                $v405 = substr($v405, 0, 16);  
            }



            // ---------------- Situacion Laboral
            //
            /*

                        $v501 = $row["id_ingresos"];        // 01 Id Ingresos
                        $v502 = $row["empleo"];             // 02 Situación laboral  138
                        $v503 = $row["ingMens"];            // 03 Ingreso Mensual
                        $v504 = $row["cobros"];             // 04 Cobros
                        $v505 = $row["ingAnual"];           // 05 Ing anual
                        $v506 = $row["ingTotal"];           // 06 Ing total
            */
            if ($v502 === "des") {
                $v502 = "Desempleado";
            }elseif ($v502 == 'emp'){
                $v502 = 'Empleo';
            }elseif ($v502 == 'aut'){
                $v502 = 'Autónomo';
            }



                // a partir de aqui, se leen bases de datos diferentes
                // ***************************************************

                // ---------------------  Problemas

                $v901 = "";         		        // 01 identif. problemas
                $vMalTra = "";				    	// 50 Mal trato
                $vDesEmp = "";				    	// 51 Desempleo
                $vIncap = "";				    	// 52 Incapacidad


                        // id_Afiliado
                    $id_afiliado = $this->codigo;

                        // Traemos la información de los problemas del id_afiliado
                    $sql="SELECT *
                        FROM problemas 
                        WHERE problemas.id_afiliado='$id_afiliado'";

                        $stmt = $conexion->prepare($sql);
                        $stmt->execute();
                        $stmt->store_result();
                        $stmt->bind_result($id_problemas, $id_afiliado, $problema);

            //            $v901 = $v901 . $row["id_problemas"] .$stmt->num_rows;		        // 01 identif. problemas

                        while($stmt->fetch()){
                            
                            $v901 = $v901 ."-" .$id_problemas;		        // 01 identif. problemas

                            if ($problema === "Maltrato") {
                                $vMalTra = "Si";
                                }elseif ($problema == 'Desempleo'){
                                    $vDesEmp = "Si";
                                }elseif ($problema == 'Incapacidad'){
                                    $vIncap = "Si";
                            }
                        }
                        $v901 = $v901 ." (" .$id_afiliado .")";		        // 01 id afiliado problemas

            // FIN ------------------   PROBLEMAS

            // -----------           Apoyos recibidos Hacienda
            //                          BBDD - apoyos
            //
            $v910 = "";         		        // 01 Apoyos Hacienda

            $vApoHFam = "";					// 50 Apoyo Familia numero
            $vFamHNum = "";					// 50 Familia numerosa
            $vMonHHac = "";					// 51 Monto Haciendi
            $vAnuHHac = "";					// 52 Monto Anual Hacienda
            $vFreHHac = "";					// 52 Frecuencia Anual Hacienda

            // ------------------    Apoyos recibidos Caritas
            $vApoCar = "";					    // x53 Alimentos Caritas id
            $vAliCar = "";					    // x53 Alimentos Caritas si/no
            $vMonCar = "";					    // x54 Monto caritas
            $vAnuCar= "";		    		// x55 Monto anual caritas
            $vFreCar= "";		    		// x55 Frecuencia anual caritas

            // Apoyos recibidos Municipal
            $vApoMCom = "";					    // x53 Alimentos Caritas id
            $vBecMCom = "";					    // x58 Beca comedor

            // Apoyos recibidos Iglesia
            $vAlimIgl1 = "";		           
            $vAlimIgl2 = "";		            	// x57 Alimentos iglesia

            // Apoyos recibidos Generalitat Renta Garantizada
            $vApoGaR = "";
            $vRenGar = "";					// 58 Renta Garantizada si/no
            $vMonGar = "";					// 59 Monto Generalitat
            $vAnuGar = "";					// 60 Monto anual ''
            $vFreGar = "";					// 60 frecuencia

            // Alquiler - Hipoteca Generalitat
            $vApoAlq = "";  
            $vAlqHip = "";					// 61 Otorgado si/no
            $vMonHip = "";					// 62 Monto mensual hipoteca
            $vAnuHip = "";					// 63 Monto anual
            $vFreHip = "";					// 63 frecuencia

            // Generalitat Suministros 
            $vApoSum = "";  
            $vAlqSum = "";					// 61 Otorgado si/no
            $vMonSum = "";					// 62 Monto mensual Sumnistro
            $vAnuSum = "";					// 63 Monto anual
            $vFreSum = "";					// 63 frecuencia

            // Generalitat Minusvalia
            $vApoMin = "";  
            $vAlqMin = "";					// 61 Otorgado si/no
            $vMonMin = "";					// 62 Monto mensual Minusvalia
            $vAnuMin = "";					// 63 Monto anual
            $vFreMin = "";					// 63 frecuencia

            // Generalitat Familia Numerosa
            $vApoFam = "";  
            $vAlqFam = "";					// 61 Otorgado si/no
            $vMonFam = "";					// 62 Monto mensual Familia Numerosa
            $vAnuFam = "";					// 63 Monto anual
            $vFreFam = "";					// 63 frecuencia

            // Dependencia Generalitat
            $vApoDep = "";  
            $vAlqDep = "";					// 61 Otorgado si/no
            $vMonDep = "";					// 62 Monto mensual Dependencia Generalitat
            $vAnuDep = "";					// 63 Monto anual
            $vFreDep = "";					// 63 frecuencia

            // Inem Desempleo
            $vApoDes = "";  
            $vAlqDes = "";					// 61 Otorgado si/no
            $vMonDes = "";					// 62 Monto mensual Inem Desempleo
            $vAnuDes = "";					// 63 Monto anual
            $vFreDes = "";					// 63 frecuencia

            // Inem Ayuda Familiar
            $vApoFai = "";  
            $vAlqFai = "";					// 61 Otorgado si/no
            $vMonFai = "";					// 62 Monto mensual Inem Ayuda Familiar
            $vAnuFai = "";					// 63 Monto anual
            $vFreFai = "";					// 63 frecuencia

            // Inem Ayuda Renta Activa Inserción RAI
            $vApoRai = "";  
            $vAlqRai = "";					// 61 Otorgado si/no
            $vMonRai = "";					// 62 Monto mensual RAI
            $vAnuRai = "";					// 63 Monto anual
            $vFreRai = "";					// 63 frecuencia

            // Inem seg. Social Fam Numerosa    porque no sale ??

            $vApoSaa21 = ""; 
            $vAlqSaa21 = "";					// 61 Otorgado si/no
            $vMonSaa21 = "";					// 62 Monto mensual SS Fam Numerosa
            $vAnuSaa21 = "";					// 63 Monto anual
            $vFreSaa21 = "";					// 63 frecuencia

            // Seg. Social Minusvalia
            $vApoSmi = "";  
            $vAlqSmi = "";					// 61 Otorgado si/no
            $vMonSmi = "";					// 62 Monto mensual SS Minusvalia
            $vAnuSmi = "";					// 63 Monto anual
            $vFreSmi = "";					// 63 frecuencia

            // Seg. Social Transporte
            $vApoStr1 = "";  
            $vAlqStr1 = "";					// 61 Otorgado si/no
            $vMonStr1 = "";					// 62 Monto mensual SS Minusvalia
            $vAnuStr1 = "";					// 63 Monto anual
            $vFreStr1 = "";					// 63 frecuencia



                // id_Afiliado
            $id_afiliado = $this->codigo;

                // Traemos la información de los problemas del id_afiliado
            $sql="SELECT *
                FROM apoyos 
                WHERE apoyos.id_afiliado='$id_afiliado'";

                $stmt = $conexion->prepare($sql);
                $stmt->execute();
                $stmt->store_result();
                $stmt->bind_result($id_apoyo, $id_afiliado, $frec, $mon, $monAnu, $apoyo, $condicion);

                // $v901 = $v901 . $row["id_problemas"] .$stmt->num_rows;		        // 01 identif. problemas

                while($stmt->fetch()) {
                    
                    $v910 = $id_afiliado;		       

                    if ($apoyo === "HacFamNum") {       // apoyo Hacienda Fam Numerosa
                        $vApoHFam = $id_apoyo;
                        $vFamHNum = "Si";
                        $vMonHHac = $mon;
                        $vAnuHHac = $monAnu;
                        $vFreHHac  = $frec;

                        }elseif ($apoyo == 'CarAli'){       // apoyo Caritas
                            $vApoCar = $id_apoyo;
                            $vAliCar = "Si";
                            $vMonCar = $mon;
                            $vAnuCar= $monAnu;
                            $vFreCar= $frec;

                        }elseif ($apoyo == 'MunCom'){           // apoyo Municipal Comedor
                            $vApoMCom = $id_apoyo;
                            $vBecMCom = $frec;
                        
                        }elseif ($apoyo == 'IglAli'){           // apoyo Iglesia
                            $vAlimIgl1 = $id_apoyo;
                            $vAlimIgl2 = $frec;

                        }elseif ($apoyo == 'GenRen'){           // apoyo Generalitat Renta Garantizada
                            $vApoGaR = $id_apoyo;
                            $vRenGar = "Si";
                            $vMonGar = $mon;
                            $vAnuGar = $monAnu;
                            $vFreGar = $frec;

                        }elseif ($apoyo == 'GenAlq'){           // apoyo Generalitat Alquiler
                            $vApoAlq = $id_apoyo;
                            $vAlqHip = "Si";
                            $vMonHip = $mon;
                            $vFreHip = $frec;
                            $vAnuHip = $monAnu;

                        }elseif ($apoyo == 'GenSum'){           // apoyo Generalitat Suministro
                            $vApoSum = $id_apoyo;
                            $vAlqSum = "Si";
                            $vMonSum = $mon;
                            $vFreSum = $frec;
                            $vAnuSum = $monAnu;

                        }elseif ($apoyo == 'GenMin'){           // apoyo Generalitat Minusvalia
                            $vApoMin = $id_apoyo;
                            $vAlqMin = "Si";
                            $vMonMin = $mon;
                            $vFreMin = $frec;
                            $vAnuMin = $monAnu;

                        }elseif ($apoyo == 'GenFamNum'){           // apoyo S.S. Fam Numerosa
                            $vApoFam = $id_apoyo;
                            $vAlqFam = "Si";
                            $vMonFam = $mon;
                            $vFreFam = $frec;
                            $vAnuFam = $monAnu;

                        }elseif ($apoyo == 'GenDep'){           // apoyo Generalitat Dependencia 
                            $vApoDep = $id_apoyo;
                            $vAlqDep = "Si";
                            $vMonDep = $mon;
                            $vFreDep = $frec;
                            $vAnuDep = $monAnu;

                        }elseif ($apoyo == 'IneDes'){           // apoyo Inem Desempleo
                            $vApoDes = $id_apoyo;
                            $vAlqDes = "Si";
                            $vMonDes = $mon;
                            $vFreDes = $frec;
                            $vAnuDes = $monAnu;

                        }elseif ($apoyo == 'IneAyu'){           // apoyo Inem Ayud Familiar
                            $vApoFai = $id_apoyo;
                            $vAlqFai = "Si";
                            $vMonFai = $mon;
                            $vFreFai = $frec;
                            $vAnuFai = $monAnu;

                        }elseif ($apoyo == 'IneRai'){           // apoyo Inem RAI
                            $vApoRai = $id_apoyo;
                            $vAlqRai = "Si";
                            $vMonRai = $mon;
                            $vFreRai = $frec;
                            $vAnuRai = $monAnu;
                            
                        }elseif ($apoyo == 'SegFamNum'){          // apoyo SS Fam Num
                            $vApoSaa21 = $id_apoyo;
                            $vAlqSaa21 = "Si";
                            $vMonSaa21 = $mon;
                            $vFreSaa21 = $frec;
                            $vAnuSaa21 = $monAnu;

                        }elseif ($apoyo == 'SegMin'){           // apoyo SS Fam Num
                            $vApoSmi = $id_apoyo;
                            $vAlqSmi = "Si";
                            $vMonSmi = $mon;
                            $vFreSmi = $frec;
                            $vAnuSmi = $monAnu;

                        }elseif ($apoyo == 'SegTra'){           // apoyo SS Transporte
                            $vApoStr1 = $id_apoyo;
                            $vAlqStr1 = "Si";
                            $vMonStr1 = $mon;
                            $vFreStr1 = $frec;
                            $vAnuStr1 = $monAnu;
                        }
                }
                $v910 = $v910 ." (" .$id_afiliado .")";		        // 01 id afiliado problemas
          

            // FIN ------------------   Apoyos hacienda


            if ($vFreHHac === "men") {       // Apoyos recibidos Hacienda
                $vFreHHac = "Mensual";
            }

            if ($vFreCar === "men") {      // x55 Frecuencia anual caritas
                $vFreCar = "Mensual";
            }

            if ($vFreGar === "men") {      // x55 Frecuencia anual caritas
                $vFreGar = "Mensual";
            }

            if ($vFreHip === "men") {      // x55 Frecuencia Hipoteca Generalitat
                $vFreHip = "Mensual";
            }

            if ($vFreSum === "men") {      // x55 Frecuencia Generalitat Suministros
                $vFreSum = "Mensual";
            }

            if ($vFreMin === "men") {      // x55 Frecuencia Generalitat Minusvalia
                $vFreMin = "Mensual";
            }

            if ($vFreFam === "men") {      // x55 Frecuencia Generalitat Familia Numerosa
                $vFreFam = "Mensual";
            }
/*         }   // llave método
    }       // llave clase
 */

        //////////////////////////////////////////////////////
        // FIN ADQUIRIR VARIABLES




    // Include the main TCPDF library (search for installation path).

    require_once('tcpdf_include.php');




    // Configuraciones para cabecera
    // Extend the TCPDF class to create custom Header and Footer






// create new PDF document

// Include the main TCPDF library (search for installation path).
	require_once('tcpdf_include.php');

// $ti = new imprimirAfiliado();
// $ti->traerImpresionAfiliado();

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    
setlocale(LC_TIME, "spanish");
$dataAvui = date("d.m.y");
$dataAvui = str_replace("/", "-", $dataAvui);			
$newDate = date("d-m-Y", strtotime($dataAvui));				
$dataAvui = strftime("%d de %B de %Y", strtotime($newDate));
    //devuelve: Noviembre de 2017

    // Cabecera
$Cabecera = '     Impreso el día '
            .$dataAvui
            .'                     '
            .  'Ficha de Afiliado No.  '
            .$v101; 


// set default header data
//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,255), array(0,64,128));

$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, '' , $Cabecera , array(0,0,255), array(0,0,0));
$pdf->setFooterData(array(0,64,0), array(0,64,128));


// set margins
$pdf->SetMargins("7", "17", "7");
//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
//$pdf->SetMargins("7", PDF_MARGIN_TOP, "7");
//$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
 // $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

/*
// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/spa.php')) {
	require_once(dirname(__FILE__).'/lang/spa.php');
	$pdf->setLanguageArray($l);
}
*/

// ---------------------------------------------------------

// Grupo de páginas
$pdf->startPageGroup();

// add a page
$pdf->AddPage();



// ------------------ Bloque 1 -------

$pdf->SetFont('helvetica', '', 9.5);

$tbl1 = <<<EOD

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

.tableInt {
   padding: 4px 3px;
   border-right: 1px solid black;
}

th {
    text-align: left;
    line-height: 21px;    
    font-size: 7px;
    color: #FF0000;
}

td {
    text-align: left;
    line-height: 21px;
    font-size: 8px;
    border-bottom: 0.5px solid #404040;
    border-top: 0.5px solid #404040;
    border-left: 0.5px solid #404040;
    border-right: 0.5px solid #404040; 
}
.tdCap {
    text-align: left;
    border-top: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white;
    line-height: 21px;
}

.tdCap1 {
    text-align: left;
    border-top: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white;
    line-height: 15px;
}

.tdCap2 {
    text-align: left;
    border-top: 1px solid white;
    border-bottom: 1px solid white;
    border-right: 5px solid white; 
    border-left: 5px solid white;
    line-height: 15px;
}
</style>

<!-- TABLA 1.1 -->

<table> <!-- INICIO DATOS PERSONALES  01 -->
    <tr>
        <td colspan="12" class="tdCap1"><br><h3>Datos personales</h3></td>
    </tr>
    <tr>
        <th colspan="6">Nombre / 1r apellido / 2o apellido</th>
        <th colspan="4">Documentación</th>
        <th colspan="2">Sexo</th>
    </tr>
    <tr>
        <td colspan="6">$v106 $v107 $v108</td>
        <td colspan="4">$v109: $v110 </td>
        <td colspan="2"> $v111</td>
    </tr>
</table>


<table> <!-- DATOS PERSONALES  02 -->
    <tr>
        <th colspan="6">Objetivos</th>
        <th colspan="4">País</th>
        <th colspan="2">Estado civil</th>
    </tr>
    <tr>
        <td colspan="6">$v1041</td>
        <td colspan="4">$v1039</td>
        <td colspan="2">$v113</td>
    </tr>
</table>

<table> <!-- DATOS PERSONALES  03 -->
    <tr>
        <th colspan="6">Email</th>
        <th colspan="4">Teléfonos</th>
        <th colspan="2">Profesión</th>
    </tr>
    <tr>
        <td colspan="6">$v119</td>
        <td colspan="4">$v117 - $v118</td>
        <td colspan="2">$v1040</td>
    </tr>
</table>


<table>     <!-- DATOS PERSONALES  04 -->
    <tr>
        <th colspan="1">Padrón</th>
        <th colspan="1">Alta</th>
        <th colspan="1">Ul.fecha</th>
        <th colspan="1">Mi.desde</th>
        <th colspan="1">Circ.Fam</th>
        <th colspan="1">Estudia</th>
        <th colspan="3">Escolaridad</th>
        <th colspan="3">Estado Civil</th>
    </tr>
    <tr>
        <td colspan="1">$v114</td>
        <td colspan="1">$v103</td>
        <td colspan="1">$v104</td>
        <td colspan="1">$v105</td>
        <td colspan="1">$v112</td>
        <td colspan="1">$v116</td>
        <td colspan="3">$v115</td>
        <td colspan="3">$v113</td>
    </tr>
</table>

        <!-- FIN DATOS PERSONALES  -->


<table>   <!-- INICIO VIVIENDA  -->
    <tr>
        <td colspan="5" class="tdCap2"></td>
    </tr>
    <tr>
    <td colspan="5" class="tdCap"><h3>Vivienda</h3></td>
</tr>

    <tr>
        <th colspan="5">Calle / escalera / puerta / cp / población</th>
                <!-- <th colspan="1">Escalera / Piso</th>
                <th colspan="1">Puerta</th>
                <th colspan="1">Población</th> -->
    </tr>
    <tr>
        <td colspan="5";>$v123,  $v124, $v125-$v126, $v128, $v127</td>
        
                <!-- <td colspan="1";>$v124 / $v125</td>
                <td colspan="1";>$v126</td>
                <td colspan="1";>$v127</td> -->
    </tr>

    <tr>
        <th colspan="1">Reside ahí </th>
        <th colspan="1">Condiciones </th>
        <th colspan="1">Posesión </th>
        <th colspan="1">Apoderado </th>
        <th colspan="1">Banco</th>
    </tr>
    <tr>
        <td>$v129</td>
        <td>$v130</td>
        <td>$v131</td>
        <td>$v132</td>
        <td>$v133</td>
    </tr>
</table>

<!-- TABLA 2.1 -->
<table>
    <tr>
        <td colspan="5" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="5" class="tdCap"><h3>Extranjeria / Cuotas</h3></td>
    </tr>
    <tr>
        <th colspan="1">Situación</th>
        <th colspan="1">Indocumentado</th>
        <th colspan="1">Cuota Inscrip.</th>
        <th colspan="1">Cuota Consulta</th>
        <th colspan="1">Total a pagar</th>
    </tr>
    <tr>
        <td>$v120</td>                
        <td>$v121</td>
        <td>$vCuotaPri</td>
        <td>$vCuotaCon</td>
        <td>$vCuotaTot</td>        
    </tr>
</table>

<!-- TABLA 2.2 -->
<table>
    <tr>
        <td colspan="5" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="5" class="tdCap"><h3>Deshaucio</h3></td>
    </tr>
    <tr>
        <th colspan="1">Fich. Afiliado</th>
        <th colspan="1">Fecha Registro</th>
        <th colspan="1">Nota Deshaucio</th>
        <th colspan="1">Status</th>
        <th colspan="1">Fecha Deshaucio</th>
    </tr>
    <tr>
        <!-- <td>$v134 - no. $v801 </td> -->
        <td>$v134</td>
        <td>$v805</td>
        <td>$v804</td>
        <td>$v806</td>
        <td>$v803</td>
    </tr>
</table>

<!-- TABLA 2.3 -->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Abogado</h3></td>
    </tr>
    <tr>
        <th colspan="1">Asignado</th>
        <th colspan="1">Nombre Abogado</th>
        <th colspan="1">Teléfono Abog.</th>
        <th colspan="1">Notas Abogado</th>
    </tr>
    <tr>
        <!-- <td>$v135 / el no. $v201</td> anulado -->
        <td>$v135</td>
        <td>$v203 </td>
        <td>$v204</td>
        <td>$v205</td>
    </tr>
</table>

<!-- TABLA 2.4 -->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Mesa de Emergencia</h3></td>
    </tr>
    <tr>
        <th colspan="1">Mesa Otorgada</th>
        <th colspan="1">Nombre Mesa</th>
        <th colspan="1">Teléfono Mesa</th>
        <th colspan="1">Notas Mesa</th>
    </tr>
    <tr>
        <!-- <td>$v402 / no $v401</td> anulado -->
        <td>$v402</td>
        <td>$v403</td>
        <td>$v404</td>
        <td>$v405</td>
    </tr>
</table>

<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>

    <tr>
        <td colspan="4" class="tdCap"><h3>Servicios Sociales</h3></td>
    </tr>
    <tr>
        <th colspan="1">Servicio Otorgado</th>
        <th colspan="1">Nombre Serv</th>
        <th colspan="1">Teléfono Serv</th>
        <th colspan="1">Notas Serv</th>
    </tr>
    <tr>
        <!-- <td>$v136 / el no. $v301</td>  anulado -->
        <td>$v136</td>
        <td>$v303</td>
        <td>$v304</td>
        <td>$v305</td>
    </tr>
</table>


<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>

<!-- TABLA 2.6 -->
<table>
    <tr>
        <td colspan="5" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="5" class="tdCap"><h3>Ingresos - Solvencia</h3></td>
    </tr>

    <tr>
        <th colspan="1">Situación Laboral</th>
        <th colspan="1">Ingr. Mensual</th>
        <th colspan="1">Cobros</th>
        <th colspan="1">Ingreso Anual</th>
        <th colspan="1">Ingreso Total</th>
    </tr>
    <tr>
     <!--   <td colspan="2">$v502 / no $v501</td>  anulado -->
        <td>$v502</td>
        <td>$v503</td>
        <td>$v504</td>
        <td>$v505</td>
        <td>$v506</td>
    </tr>
</table>


<!-- TABLA 3.1 -->
<table>
    <tr>
        <td colspan="3" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="3" class="tdCap"><h3>Problemas</h3></td>
    </tr>
    <tr>
      <!--   <th colspan="1">Número</th>  anulado -->
        <th colspan="1">Maltrato </th>
        <th colspan="1">Desempleo</th>
        <th colspan="1">Incapacidad</th>
    </tr>
    <tr>
     <!--    <td>$v901</td>  anulado -->
        <td>$vMalTra</td>
        <td>$vDesEmp</td>
        <td>$vIncap</td>
    </tr>
</table>


<!-- TABLA 3.2 -->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Apoyos recibidos Hacienda</h3></td>
    </tr>
    <tr>
     <!--    <th colspan="1">no. Apoyo</th>   anulado -->
        <th colspan="1">Familia Num.</th>
        <th colspan="1">Frecuencia</th>
        <th colspan="1">Monto Hacienda</th>
        <th colspan="1">Monto Anu. Hac.</th>
    </tr>
    <tr>
    <!--    <td>$vApoHFam</td>   -->
        <td>$vFamHNum</td>
        <td>$vFreHHac</td>
        <td>$vMonHHac</td>
        <td>$vAnuHHac</td>
    </tr>
</table>


<!-- TABLA 3.3 -->
<table>
    <tr>
        <td colspan="6" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="6" class="tdCap"><h3>Otros apoyos recibidos</h3></td>
    </tr>
    <tr>
     <!--    <th colspan="1">no. Caritas</th>  -->
        <th colspan="1">Alim. Caritas</th>
        <th colspan="1">Frecuencia</th>
        <th colspan="1">Mont.Caritas</th>
        <th colspan="1">Anua.Caritas</th>
        <th colspan="1">Beca Comedor</th>
        <th colspan="1">Ali. Iglesia</th>
    </tr>
    <tr>
     <!--    <td>$vApoCar</td>  -->
        <td>$vAliCar</td>
        <td>$vFreCar</td>
        <td>$vMonCar</td>
        <td>$vAnuCar</td>
<!-- <td>($vApoMCom) $vBecMCom</td>  -->
<!-- <td>($vAlimIgl1) $vAlimIgl2</td> -->
        <td>$vBecMCom</td>
        <td>$vAlimIgl2</td>
    </tr>
</table>

<!-- TABLA 3.4 -->

<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Renta Garantizada Generalitat</h3></td>
    </tr>
    <tr>
     <!--    <th colspan="1">no. Ren.Garant.</th>  anulado -->
        <th colspan="1">Ren.Garant.</th>
        <th colspan="1">Frecuencia</th>
        <th colspan="1">Monto Renta</th>
        <th colspan="1">Anual Renta</th>
    </tr>
    <tr>
  <!--  <td>$vApoGaR</td>  -->
        <td>$vRenGar</td>
        <td>$vFreGar</td>
        <td>$vMonGar</td>
        <td>$vAnuGar</td>
    </tr>
</table>

<!-- TABLA 3.5-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Apoyos Generalitat Hipoteca</h3></td>
    </tr>
    <tr>
    <!--    <th colspan="1">no. Hip.Gene.</th>  -->
        <th colspan="1">Alq.Hip.Gene.</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Hip.Gene.</th>
        <th colspan="1">Anual Hip.Gene</th>
    </tr>
    <tr>
     <!--   <td>$vApoAlq</td>  -->
        <td>$vAlqHip</td>
        <td>$vFreHip</td>
        <td>$vMonHip</td>
        <td>$vAnuHip</td>
    </tr>
</table>

<!-- TABLA 3.6-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Suministros Generalitat</h3></td>
    </tr>
    <tr>
     <!--    <th colspan="1">no. Sum.Gene.</th>  -->
        <th colspan="1">Sumin. Gene.</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Sum.Gene.</th>
        <th colspan="1">Anual Sum.Gene</th>
    </tr>
    <tr>
     <!--   <td>$vApoSum</td>  -->
        <td>$vAlqSum</td>
        <td>$vFreSum</td>
        <td>$vMonSum</td>
        <td>$vAnuSum</td>
    </tr>
</table>


<!-- TABLA 3.7-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Minusvalia Generalitat</h3></td>
    </tr>
    <tr>
     <!--   <th colspan="1">no. Min.Gene.</th>  -->
        <th colspan="1">Minus. Gene.</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Min.Gene.</th>
        <th colspan="1">Anual Min.Gene</th>
    </tr>
    <tr>
     <!--   <td>$vApoMin</td>  -->
        <td>$vAlqMin</td>
        <td>$vFreMin</td>
        <td>$vMonMin</td>
        <td>$vAnuMin</td>
    </tr>
</table>

<!-- TABLA 3.8-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Generalitat Fam. Numerosa</h3></td>
    </tr>
    <tr>
      <!--  <th colspan="1">no. Gen Fam. Num.</th>  anulado -->
        <th colspan="1">Fam. Generalitat</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Fam. Gen</th>
        <th colspan="1">Anual Fam. Gen</th>
    </tr>
    <tr>
     <!--   <td>$vApoFam</td>  -->
        <td>$vAlqFam</td>
        <td>$vFreFam</td>
        <td>$vMonFam</td>
        <td>$vAnuFam</td>
    </tr>
</table>

<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>

<!-- TABLA 3.9-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Dependencia Generalitat</h3></td>
    </tr>
    <tr>
     <!--   <th colspan="1">no. Depen.Gen.</th> -->
        <th colspan="1">Depend. Gener.</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Dep. Ge.</th>
        <th colspan="1">Anual Dep. Ge.</th>
    </tr>
    <tr>
     <!--   <td>$vApoDep</td>  -->
        <td>$vAlqDep</td>
        <td>$vFreDep</td>
        <td>$vMonDep</td>
        <td>$vAnuDep</td>
    </tr>
</table>

<!-- TABLA 3.9-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Inem Desempleo</h3></td>
    </tr>
    <tr>
   <!--     <th colspan="1">no. Des Inem</th> -->
        <th colspan="1">Desempleo Inem</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Des.Inem</th>
        <th colspan="1">Anual Des.Inem</th>
    </tr>
    <tr>
      <!--   <td>$vApoDes</td>  -->
        <td>$vAlqDes</td>
        <td>$vFreDes</td>
        <td>$vMonDes</td>
        <td>$vAnuDes</td>
    </tr>
</table>

<!-- TABLA 3.9-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Inem Ayuda Familiar</h3></td>
    </tr>
    <tr>
     <!--   <th colspan="1">no. Fam. Inem</th>  -->
        <th colspan="1">Ay. Fam. Inem</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto Fam.Inem</th>
        <th colspan="1">Anual Fam.Inem</th>
    </tr>
    <tr>
     <!--   <td>$vApoFai</td>  -->
        <td>$vAlqFai</td>
        <td>$vFreFai</td>
        <td>$vMonFai</td>
        <td>$vAnuFai</td>
    </tr>
</table>

<!-- TABLA 3.10-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Inem Renta Activa Inserción RAI</h3></td>
    </tr>
    <tr>
      <!--  <th colspan="1">no. RAI Inem</th>  -->
        <th colspan="1">RAI Inem</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto RAI Inem</th>
        <th colspan="1">Anual RAI Inem</th>
    </tr>
    <tr>
      <!--  <td>$vApoRai</td> -->
        <td>$vAlqRai</td>
        <td>$vFreRai</td>
        <td>$vMonRai</td>
        <td>$vAnuRai</td>
    </tr>
</table>

<!-- TABLA 3.11-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Seguridad social Familia Numerosa</h3></td>
    </tr>
    <tr>
      <!--  <th colspan="1">no. SS Fam Num</th>  -->
        <th colspan="1">SS FamNum</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto SS FaNum</th>
        <th colspan="1">Anual SS FaNum</th>
    </tr>
    <tr>
      <!--  <td>$vApoSaa21</td>  -->
        <td>$vAlqSaa21</td>
        <td>$vFreSaa21</td>
        <td>$vMonSaa21</td>
        <td>$vAnuSaa21</td>
    </tr>
</table>

<!-- TABLA 3.12-->
<table>
    <tr>
        <td colspan="4" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="4" class="tdCap"><h3>Seguridad social Minusvalia</h3></td>
    </tr>
    <tr>
     <!--   <th colspan="1">no. SS Minusvalia</th>  -->
        <th colspan="1">SS Minus</th>
        <th colspan="1">Frequencia</th>
        <th colspan="1">Monto SS Min</th>
        <th colspan="1">Anual SS Min</th>
    </tr>
    <tr>
      <!--  <td>$vApoSmi</td>  -->
        <td>$vAlqSmi</td>
        <td>$vFreSmi</td>
        <td>$vMonSmi</td>
        <td>$vAnuSmi</td>
    </tr>

</table>

<!-- TABLA 3.13-->
<table>
    <tr>
        <td colspan="5" class="tdCap2"></td>
    </tr>
    <tr>
        <td colspan="1" class="tdCap"><h3>Seg. Soc. Transporte</h3></td>
    </tr>
    <tr>
     <!--   <th colspan="1">no. SS Transp</th>  -->
        <th colspan="1">Otorgado</th>
    </tr>
    <tr>
     <!--   <td>$vApoStr1</td>  -->
        <td>$vAlqStr1</td>
    </tr>
</table>

EOD;
$pdf->writeHTML($tbl1, true, false, false, false, '');


/*
<!-- SALTO DE PÁGINA -->
<br pagebreak="true"/>
*/


//Close and output PDF document

$pdfAfiliado = $_GET["codigo"] ."-" .$v101;
//$id_afiliado = $this->codigo;


$pdf->Output('afiliado ' .$pdfAfiliado .'.pdf', 'I');



  }  // llave del metodo  -traerImpresionAfiliado()
}   // llave de la clase  -imprimirAfiliado()


// Instacio la clase 
// Recojo la variable codigo
// Imprimo los datos

$miAfiliado = new imprimirAfiliado();
 $miAfiliado -> codigo = $_GET["codigo"];
$miAfiliado -> traerImpresionAfiliado();


//============================================================+
// END OF FILE
//============================================================+




