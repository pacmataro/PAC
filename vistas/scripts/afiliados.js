/*
 *data: 2021-02-17
 */

// Función que se ejecuta al inicio

function init() {

	mostrarform(false);		// NO MUESTRA EL FORMULARIO
	listar();

	$("#formulario").on("submit",function(e) {
		guardaryeditar(e);
	})
}

	// Función limpiar

function limpiar() {

	//const tiempoTranscurrido = Date.now();
	//const hoy = new Date(tiempoTranscurrido);
	// hoy.toLocaleDateString();

	
		$("#id_afiliado").val("");	// 00
		$("#idInt").val("");		// 01
		$("#tipoAlta").val("");		// 02

		/* inicializo la fecha */
		var hoy = new Date();
		hoy =  hoy.getFullYear() + "-" + (hoy.getMonth() +1) + "-" + hoy.getDate();
	
		$("#fecAlt").val(hoy);		// 03

		$("#mieDes").val("");		// 04
		$("#afiNom").val("");	
		$("#apPat").val("");	
		$("#apMat").val("");
		$("#afiId").val("");
		$("#numId").val("");
		$("#sex").val("");
		$("#eCiv").val("");
		$("#cirFam").val("");
		$("#emp").val("");
		$("#afiEsc").val("");	
		$("#afiEst").val("");
		$("#afiTel").val("");
		$("#afiCel").val("");
		$("#afiMai").val("");
		$("#extSit").val("");
		$("#indSit").val("");
		$("#monIns").prop("readonly",false);
		$("#monMes").prop("readonly",false);
		$("#monCon").prop("readonly",false);
		$("#cal").val("");
		$("#esc").val("");
		$("#pis").val("");
		$("#pta").val("");
		$("#pob").val("");
		$("#cod").val("");
		$("#vivAct").val("");
		$("#vivCon").val("");
		$("#vivPos").val("");
		$("#vivApo").val("");
		$("#vivBan").val("");
		
		$("#des").val("NO");							// 33 afiliados - 7 desahucios
		$("#fecDes").val("");						// 4
		$("#fecDes").prop("readonly",false);
		$("#desHora").val("");						// 5
		$("#desHora").prop("readonly",false);
		$("#desNot").val("");						// 6
		$("#desNot").prop("readonly",false);

		$("desDemanda").val("");
		$("desDemanda").prop("readonly",false);
		$("desJuzgado").val("");
		$("desJuzgado").prop("readonly",false);
		$("desNumJuzgado").val("");
		$("desNumJuzgado").prop("readonly",false);
		$("desPobJuzgado").val("");
		$("desPobJuzgado").prop("readonly",false);


		$("#asiAbo").val("");
		$("#nomAbo").val("");
		$("#notAbo").val("");
		$("#telAbo").val("");
		$("#labSit").val("");
		$("#asiSer").val("");
		$("#nomSer").val("");
		$("#telSer").val("");
		$("#notSer").val("");
		$("#asiMes").val("");
		$("#nomMes").val("");
		$("#telMes").val("");
		$("#notMes").val("");
		$("#labSit").val("");
		$("#ingMen").val("");
		$("#ingMen").prop("readonly",false);
		$("#cob").val("");
		$("#btnCanSup").show();
		$("#ingAnu").val("");
		$("#ingAnu").prop("readonly",false);
		$("#ingTot").val("");
		$("#ingTot").prop("readonly",false);

		$("#afiPais").val("");					// 40
		$("#afiProfesion").val("");				// 41
		$("#afiObjetivo").val("");				// 42

}

	//Función para cargar el nuevo id del nuevo afiliado

	
	// Función mostrar botones de formulario o de listar afiliados

function mostrarform(flag) {
	limpiar();
	if (flag)
	{
		// edito registros afiliados

		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
		$("#btnImprimirAfiliado").show();	// activo imprimir
		$("#btnCanSup").show();
	}
	else
	{
		// listo registros afiliados

		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show(); 
		$("#btnImprimirAfiliado").hide();	// desactivo imprimir
		$("#btnCanSup").hide();
	}
}

/*
 * Variables globales para imprimir el afiliado
 */

 // DATOS PERSONALES

var id_1Afiliado = 0;					// 00 variable global para imprimir
var valorNumAfil = "5555";					// 01 Num Afiliado	

var valorTipAlta = "Z";						// 02 Tipo Alta
var valorFechaAlta = "01/01/01";			// 03 Fecha de alta

var valorFechaMiembro = "01/01/1900";		// 04 Miembro desde
var valorNombre = ".";						// 05 Nombre
var valorApPaterno = ".";					// 06 Apellido Paterno

var valorApMaterno = ".";					// 07 Apellido Materno
var valorTipIdent = ".";					// 08 Tipo de Indentificación
var valorNumIdent = "0";					// 08 Número de Indentificación

var valorSexo = "";					// 10 Sexo
var valorCirFam = 0;				// 11 Circulo Familiar
var valorEstCiv = "";				// 12 Estado Civil

var valorPadron = "";				// 13 Empadronado
var valorEscola = ""				// 14 Escolaridad
var valorEstudi = "";				// 15 Estudiante

var valorTelefo  = "";				// 16 Teléfono
var valorMovil  = "";				// 17 Móvil
var valorEmail  = "";				// 18 Email


 // Vivienda
 var valorCalle = "";				// 19 Calle
 var valorEsc = "";					// 20 Escalera
 var valorPiso = "";					// 21 Piso
 var valorPta = "";					// 22 Puerta
 var valorPob = "";					// 23 Población
 var valorCpo = "";					// 24 Codi Postal

 // Condiciones vivienda
 var vResid = "";					// 25 Reside ahí
 var vCondi = "";					// 26 Condicines vivienda
 var vPoses = "";					// 27 Posesión
 var vApode = "";					// 28 Apoderado
 var vBanc = "";					// 29 Banco

  // EXTRANJERIA
  var vSitu = "";					// 30 Situación
  var vSituaInd = "";				// 31 Situacion de indocumentación

  // Cuotas
  //var vCuotaIns = 0;					// 311 Cuota Inscripción 
  var vCuotaPri = 0;					// 32 Primer mees
  var vCuotaCon = 0;					// 33 Consulta
  var vCuotaTot = 0;					// 34 Total a pagar

 // Deshaucio
 var vDicta = "";					// 35 Dictado
 var vFecDes = "";					// 36 Fecha Deshaucio
 var vNotDes = "";					// 37 Nota Deshaucio

 // Abogado
 var vAsign = "s";					// 38 Abogado asignado
 var vNomAb = "aa";					// 39 Nom Abogado
 var vTelAb = "123";				// 40 Tel Abogado
 var vNotAb = "aa";					// 41 Not Abogado

 
 // Servicios sociales
 var vOtorg = "";					// 42 Servicios otorgados
 var vNomSe = "";					// 43 Nom de servicios
 var vTelSe = "";					// 44 Tel Servicios
 var vNotSe = "";					// 45 Not Servicios


  // Mes de emergencia
 var vOtoMes = "";					// 46 Mesa emergencia otorgada
 var vNomMes = "";					// 47 Nombre mesa
 var vTelMes = "";					// 48 Tel mesa
 var vNotMes = "";					// 49 Not mesa

  // Ingresos
  var vSitLab = "";					// 50 Situacion laboral
  var vIngMen = "";					// 51 Ingres Mensual
  var vIngAnu = "";					// 52 Ingres Anual
  var vIngTot = "";					// 53 Ingres Anual


  //////////////////////////////// empieza el show

 // Problemas
 var vMalTra = "";					// 50 Mal trato
 var vDesEmp = "";					// 51 Desempleo
 var vIncap = "";					// 52 Incapacidad

 // Apoyos recibidos Hacienda
 var vFamNum = "";					// 50 Familia numerosa
 var vMontHac = "";					// 51 Monto Haciendi
 var vMontAnuHa = "";					// 52 Monto Anual Hacienda

 // Apoyos recibidos Caritas
 var vAlimCar = "";					// 53 Alimentos iglesia
 var vMontCar = "";					// 54 Monto caritas
 var vMontAnuCa= "";				// 55 Monto anual caritas

 // Apoyos recibidos Municipal
 var vBecCom = "";					// 58 Beca comedor 
 
 // Apoyos recibidos Iglesia
 var vAlimIgl = "";					// 57 Alimentos iglesia
 
 // Apoyos recibidos Generalitat
 var vRentGar = "";					// 58 Renta Garantizada
 var vMontGen = "";					// 59 Monto Generalitat
 var vMontAnu = "";					// 60 Monto anual ''

 // Alquiler - Hipoteca Generalitat
 var vAlqHip = "";					// 61 Otorganado
 var vMontHip= "";					// 62 Monto mensual hipoteca
 var vMensHip= "";					// 63 Monto anual

 // Sumnistros Generalitat
var vSumGen = "";					// 64 Sumnistros otorgada
var vMontSum= "";					// 65 Monto mensual
var vMontSum= "";					// 66 Monto Anual

 // Minusvalia Generalitat
var vMinGen = "";					//65 Minusvalia otorgada
var vMinMon = "";					//66 Monto mensual
var vMinAnu = "";					//67 Monto anual

// Familia numero Generalitat
var vFamGen = "";					//68 Familia numeroa Generalitat
var vFamMon = "";					//69 Monto mensual
var vFamAnu = "";					//70 Monto anual

// Dependencia Generalitat
var vDepGen = "";					// 71 Dependencia Generalitat
var vDepMon = "";					// 72 Monto mensual
var vDepAnu = "";					// 73 Monto anual

// Inem Desempleo
var vDesInem = "";					// 74 Desempleo Inem
var vDesMont = "";					// 75 Monto mensual
var vDesAnu = "";					// 76 Monto anual

// Inem Ayuda Familia
var vAyuInem = "";					// 77 Inem ayuda Familiar
var vMontMen = "";					// 78 Monto mensual
var vMontAnu = "";					// 79 Monto anual

// Inem RAI (renta activa inserción)
var vAyuRai = "";					// 80 Ayuda Rai
var vRaiMon = "";					// 81 Monto mensual
var vRaiAnu = "";					// 82 Monto anual

// Seguridad Social
var vSsFam = "";					// 83 Familia numerosa Seguridad Social
var vSsMon = "";					// 84 Monto mensual
var vSsAnu = "";					// 85 Monto anual

// Seguridad Minusvalia
var vMinSeg = "";					// 86 Minusvalia Seguridad social 
var VMinMon = "";					// 87 Monto mensual
var vMinAnu = "";					// 88 Monto anual

// Seguridad social transporte
var vTranSs = "";					// 89 Transporte Seguriad social


/* ============================
 * Función imprimir 1 afiliado 
 * ============================ */ 

function imprimir1Afiliado()
{
	mostrarform(false);

	// alert (id_1Afiliado);	// segumiento codigo

	
	// envio por url, los valores para imprimir

	window.open("../extensiones/TCPDF/examples/afiliado.php?codigo="+id_1Afiliado
			+"&v1="+valorNumAfil
			+"&v2="+valorTipAlta			// Datos personales
			+"&v3="+valorFechaAlta
			+"&v4="+valorFechaMiembro
			+"&v5="+valorNombre
			+"&v6="+valorApPaterno
			+"&v7="+valorApMaterno
			+"&v8="+valorTipIdent
			+"&v9="+valorNumIdent

			+"&v10="+valorSexo
			+"&v11="+valorCirFam
			+"&v12="+valorEstCiv
			+"&v13="+valorPadron
			+"&v14="+valorEscola
			+"&v15="+valorEstudi
			+"&v16="+valorTelefo
			+"&v17="+valorMovil
			+"&v18="+valorEmail

			+"&v19="+valorCalle			//	Vivienda
			+"&v20="+valorEsc
			+"&v21="+valorPiso
			+"&v22="+valorPta
			+"&v23="+valorPob
			+"&v24="+valorCpo

			+"&v25="+vResid
			+"&v26="+vCondi
			+"&v27="+vPoses
			+"&v28="+vApode
			+"&v29="+vBanc

			+"&v30="+vSitu				// Extranjeria
			+"&v31="+vSituaInd				// vCuotaIns = data.indoSit;  modificado x vSituIns (situacion indocumentado)

//			+"&v311="+vCuotaIns				// 311 Cuota Inscripción  (311 porque estaba repetido)

			+"&v32="+vCuotaPri				// 32 Cuota Inscripcion (si es regular)
			+"&v33="+vCuotaCon				// 33 Cuota Consulta (si es consulta)
			+"&v34="+vCuotaTot				// 34 Cuota TotaL  

			+"&v35="+vDicta				// Deshaucio
			+"&v36="+vFecDes
			+"&v37="+vNotDes

			+"&v38="+vAsign				// Abogado
			+"&v39="+vNomAb
			+"&v40="+vTelAb
			+"&v41="+vNotAb

			+"&v42="+vOtorg				// Servicios sociales
			+"&v43="+vNomSe
			+"&v44="+vTelSe
			+"&v45="+vNotSe

			+"&v46="+vOtoMes			// Mesa de emergencia
			+"&v47="+vNomMes
			+"&v48="+vTelMes
			+"&v49="+vNotMes

			+"&v50="+vSitLab			// Ingresos  Solvencia
			+"&v51="+vIngMen
			+"&v52="+vIngAnu
			+"&v53="+vIngTot

	, "_blank");

	//window.open("../extensiones/TCPDF/examples/example_048-afiliado.php?codigo=11&Af2=222", "_blank");
	
	//window.open("../extensiones/TCPDF/examples/example_048-afiliado.php?codigo="+id_1Afiliado
}



	//Función cancelar
function cancelarform() {
	limpiar();
	mostrarform(false);
}




	// Función listar ---------------- listar

function listar() {

	tabla = $('#tbllistado').dataTable( {
		

		language: {
				
				"decimal": "",
				"emptyTable": "No hay información",
				"info": "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
				"infoEmpty": "Mostrando 0 to 0 of 0 Entradas",
				"infoFiltered": "(Filtrado de _MAX_ total entradas)",
				"infoPostFix": "",
				"thousands": ",",
				"lengthMenu": " &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Mostrar</b> _MENU_ Entradas",
				"loadingRecords": "Cargando...",
				"processing": "Procesando...",
				"search": "Buscar:",
				"zeroRecords": "Sin resultados encontrados",
				"Column visibility": "Visibilidad",
				"Copy": "Copiar",
				"paginate": {
					"first": "Primero",
					"last": "Ultimo",
					"next": "Siguiente",
					"previous": "Anterior"
				}
			},

			"aProcessing": true,	// Activo el procesamiento del datatable
			"aServerSide": true,	// paginación y filtrado realizados por el servidor
			"info": true,
	
			"filter": true,
			"pagingType": "full_numbers",

			//dom: 'Bfrtip',			//Definí elementos del control de tabla
			dom:  '<"row"<"col-sm-6"Bl><"col-sm-6"f>>' + 
				  '<"row"<"col-sm-12"<"table-responsive"tr>>>' +
            	  '<"row"<"col-sm-5"><"col-sm-7"p>>' ,

			buttons:[
						'copyHtml5', {
							extend: 'excelHtml5',
							title:'Afiliados',
						}, {
							extend: 'csvHtml5',
							title:'Transacciones',
						}, {
							extend: 'pdf',
							title:'Afiliados',
							//messageTop: 'PDF created by Buttons for DataTables.',
							
						},
						{
							extend: 'colvis',
							text:'Columnas visibles',
						}

						//	'colvis'
					],
			columnDefs: [ {
           		 			targets: -1,
            				visible: false
       					} ],
        
			"ajax": {
				url: '../ajax/afiliados.php?op=listar',
				type : "get",
				dataType : "json",

				error: function(e) {
					console.log(e.responseText);
				}
			},

			"bDestroy": true,
			"iDisplayLength": 10,			//Paginación
			
			"order": [[ 2, "desc" ]],		//Ordenar (columna, orden='asc'endente o 'desc'endente)
			
			//"autoWidth": true,
			
			"columnDefs": [
				{
					"width": "1%" , "targets": [ 0 ] 	// opciones
					
				},
				{
					"width": "1%" , "targets": [ 1 ] 	// acuses
					
				},
				{
					"width": "1%" , "targets": [ 2 ] 		// num. de afiliado
					
				},
				{
					"width": "29%" , "targets": [ 3 ] 	// Nombre
					
				},
				{
					"width": "1%" , "targets": [ 4 ] , 	// 1r APELLIDO
					"visible": false,
					"searchable": true
					
				},
				{
					"width": "1%" , "targets": [ 5 ],		// puedo hacerlo VISIBLE o INVISIBLE EL 2o APELLIDO
					"visible": false,
					"searchable": true
				},
				{
					"width": "1%" , "targets": [ 6 ] 		// tipo C o R
					
				},
				{
					"width": "31%" , "targets": [ 7 ] 		// Documento

				},
				{
					"width": "1%" , "targets": [ 8 ], 		// no. Documento
					"visible": false,
					"searchable": true
				},
				{
					"width": "1%" , "targets": [ 9 ] 		// Estudiante
					
				},
				{
					"width": "1%" , "targets": [ 10 ] 	// 2 campos de telefono
					
				},
				{
					"width": "5%" , "targets": [ 11 ] 		// email
					
				},
				{
					"targets": [ 12 ],		// INVISIBLE SALDO 
					"visible": false,
					"searchable": false
				},
				{
					"width": "45%" , "targets": [ 13 ] 	// calle
					
				},
				{
					"width": "1%" , "targets": [ 14 ], 	// no. escalera
					"visible": false,
					"searchable": false
				},
				{
					"width": "1%" , "targets": [ 15 ], // piso
					"visible": false,
					"searchable": false
				},
				{
					"width": "1%" , "targets": [ 16 ], // puerta
					"visible": false,
					"searchable": false
				},
				{
					"width": "25%" , "targets": [ 17 ], // poblacion
					"visible": false,
					"searchable": true
				},
				{
					"targets": [ 18 ],
					"visible": false,
					"searchable": false
				},
				{
					"targets": [ 19 ],
					"visible": false,
					"searchable": false
				},
				{
					"targets": [ 20 ],
					"visible": false,
					"searchable": false
				}
				

			]

		}).DataTable();

}




	//Función para guardar o editar

function guardaryeditar(e) {

	e.preventDefault(); //No se activará la acción predeterminada del evento

	$("#btnGuardar").prop("disabled",true);

	var formData = new FormData($("#formulario")[0]);

	$.ajax({
		url: "../ajax/afiliados.php?op=guardaryeditar",
	    type: "POST",
	    data: formData,
	    contentType: false,
	    processData: false,

	    success: function(datos) {                    
	          bootbox.alert(datos);	          
	          mostrarform(false);
	          tabla.ajax.reload();
	    }

	});

	limpiar();
}


var afil_Numero_02 = "";




	// FUNCION PARA MOSTRAR EL AFILIADO QUE SE HA PEDIDO EN EL LISTADO

function mostrar(id_afiliado) {
	
	$.post("../ajax/afiliados.php?op=mostrar",{id_afiliado : id_afiliado}, 		// VOY A AJAX
				
				function(data, status) {

					data = JSON.parse(data);		
					
					mostrarform(true);						// MUESTRO EL FORMULARIO

					$("#id_afiliado").val(data.id_afiliado);
					id_1Afiliado = data.id_afiliado; 			// 00 INTERNO BBDD Afiliado
					id_afiliado = data.id_afiliado;

					//alert ("id_afiliado= " + id_afiliado + "<br>" );
					
					$("#idInt").val(data.idInt);			// 01 NO AFILIADO
					valorNumAfil = data.idInt;

					$("#tipoAlta").val(data.tipoAlta);		// 02	
					valorTipAlta = data.tipoAlta;			
					    
					$("#fecAlt").val(data.fechaAlta);		// 03
					valorFechaAlta = data.fechaAlta;	

					$("#mieDes").val(data.mieDes);			// 04
					valorFechaMiembro = data.mieDes;
					
					$("#afiNom").val(data.nomAfi);			// 05
					valorNombre = data.nomAfi;

					$("#apPat").val(data.apPat);			// 06
					valorApPaterno =  data.apPat;

					$("#apMat").val(data.apMat);			// 07
					valorApMaterno = data.apMat;

					$("#afiId").val(data.identificacion);	// 08
					valorTipIdent = data.identificacion;

					$("#numId").val(data.numId);			// 09
					valorNumIdent = data.numId;

					$("#sex").val(data.sexo);				// 10
					valorSexo = data.sexo;

					$("#eCiv").val(data.edoCivil);			// 12
					valorEstCiv = data.edoCivil;

					$("#cirFam").val(data.circulo);			// 11
					valorCirFam = data.circulo;

					$("#emp").val(data.empadronado);		//13
					valorPadron = data.empadronado;

					$("#afiEsc").val(data.escolaridad);		// 14
					valorEscola = data.escolaridad;

					$("#afiEst").val(data.estudiante);		// 15
					valorEstudi = data.estudiante;

					$("#afiTel").val(data.afiTel);			// 16
					valorTelefo = data.afiTel;
				
					$("#afiCel").val(data.celular);			// 17
					valorMovil = data.celular;

					$("#afiMai").val(data.mail);			// 18
					valorEmail = data.mail

					// Extranjeria

					$("#extSit").val(data.situacion);
					vSitu = data.situacion;					// 30 Situación extranjeria (orden, indocumentado, Arraigo, Reagrupación)
					// alert (data.situacion);

					$("#indSit").val(data.indoSit);			// 31 Situacion, 1-perdida, 2-no tramitada (solo si está indocumentado)
					vSituaInd = data.indoSit;				// vCuotaIns = data.indoSit;  modificado x vSituIns (situacion indocumentado)
					// alert (data.indoSit);


					$("#monIns").prop("readonly",true);		// 32	Cuota Inscripción
					vCuotaPri = data.monIns;
					// alert (data.monIns);

					$("#monMes").prop("readonly",true);		// 33	Primer mes
					vCuotaCon = data.monMes;
					// alert (data.monMes);

					$("#monCon").prop("readonly",true);		// 34	Consulta (solo si es consulta el Tipo de Alta)
					vCuotaTot = data.monCon;
					// alert (data.monCon);

					
					// vivienda

					$("#cal").val(data.calle);				// 19
					valorCalle = data.calle;			

					$("#esc").val(data.escalera);			// 20
					valorEsc = data.escalera;

					$("#pis").val(data.piso);				// 21
					valorPiso = data.piso;

					$("#pta").val(data.puerta);				// 22
					valorPta = data.puerta;

					$("#pob").val(data.poblacion);			// 23
					valorPob = data.poblacion;

					$("#cod").val(data.cpostal);			// 24
					valorCpo = data.cpostal;

					$("#vivAct").val(data.reside);		// 25
					vResid = data.reside;

					$("#vivCon").val(data.condiciones);		// 26
					vCondi = data.condiciones;

					$("#vivPos").val(data.posesion);		// 27
					vPoses = data.posesion;

					$("#vivApo").val(data.apoderado);		// 28
					vApode = data.apoderado;

					$("#vivBan").val(data.banco);			// 29
					vBanc = data.banco;

						// Deshaucio ( no lee porqueya tiene su apartado para consultas )
 
					//$("#des").val(data.desahucio);				// deshucio 7  - 34
					//vDicta = data.desahucio;

					//$("#fecDes").val(data.fecDes);
					//$("#fecDes").prop("readonly",true);			// desahucio 4  
					//vFesDes = data.vFecDes;

					//$("#desHora").val(data.desHora);
					//$("#desHora").prop("readonly",true);		// desahucio 5
					//vNotDes = data.desNot;

					//$("#desNot").val(data.desNot);
					//$("#desNot").prop("readonly",true);			// desahucio 6 
					//vNotDes = data.desNot; 
					
					//	$("#des").val(data.desStatus);
					//	$("#des").prop("readonly",true);			// desahucio 7 -es lo mismo que #des 
					//	vNotDes = data.desNot;

	 					// Abogado

					$("#asiAbo").val(data.abogado);					// 38 Abogado asignado
					vAsign = data.abogado;

					$("#nomAbo").val(data.nomAbo);					// 39 Nom Abogado
					vNomAb = data.nomAbo;
					//alert (data.nomAbo);

					$("#telAbo").val(data.telAbo);
					vTelAb = data.telAbo;							// 40 Tel Abogado

					$("#notAbo").val(data.notAbo);
					vNotAb = data.notAbo;							// 41 Tel Abogado


						 				// Servicios sociales

					  // Servicios sociales
 
					$("#asiSer").val(data.servicios);
					vOtorg = data.servicios;					// 42 Servicios otorgados
					//alert (vOtorg);

					$("#nomSer").val(data.nomSer);
					vNomSe = data.nomSer;						// 43 Nom de servicios
					
					$("#telSer").val(data.telSer);
					vTelSe = data.telSer;						// 44 Tel Servicios

					$("#notSer").val(data.notSer);
					vNotSe = data.notSer;						// 45 Not Servicios

					// Mesa de emergencia

					$("#asiMes").val(data.mesas);
					vOtoMes = data.mesas;					// 46 Mesa emergencia otorgada
					
					$("#nomMes").val(data.nomMes);
					vNomMes = data.nomMes;					// 47 Nombre mesa

					$("#telMes").val(data.telMes);
					vTelMes = data.telMes;					// 48 Tel mesa

					$("#notMes").val(data.notMes);
					vNotMes = data.notMes;					// 49 Not mesa

						// Ingresos, viene de la bbdd de 'Solvencia'

						//	$("#labSit").val(data.empleo);		// antes estaba repetido
					$("#labSit").val(data.empleo);
					vSitLab = data.empleo;					// 50 Situacion laboral

					$("#ingMen").val(data.ingMens);
					vIngMen = data.ingMens;					// 51 Ingres Mensual
					$("#ingMen").prop("readonly",true);

					$("#cob").val(data.cobros);
					$("#cob").hide();

					$("#ingAnu").val(data.ingAnual);
					vIngAnu = data.ingAnual;					// 52 Ingres Anual
					$("#ingAnu").prop("readonly",true);

					$("#ingTot").val(data.ingTotal);
					vIngTot = data.ingTotal;					// 53 Ingres Anual
					$("#ingTot").prop("readonly",true);

					// Problemas
					// var vMalTra = "";					// 50 Mal trato
					// var vDesEmp = "";					// 51 Desempleo
					// var vIncap = "";						// 52 Incapacidad
					
					vMalTra = data.problema;					// 50  Maltrato por ahora no funciona
					//alert (data.problema);

					$("#afiPais").val(data.afi_Pais);			// 40
					$("#afiProfesion").val(data.afi_Profesion);	// 41
					$("#afiObjetivo").val(data.afi_Objetivo);	// 42

				}
			)
 	
}



	// Función para desactivar registros

function desactivar(id_afiliado) {
	bootbox.confirm("¿Está Seguro de desactivar la transacción?", function(result){
		if(result)
        {
        	$.post("../ajax/afiliados.php?op=desactivar", {id_afiliado : id_afiliado}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

	// Función para activar registros

function activar(id_afiliado) {
	bootbox.confirm("¿Está Seguro de activar la transacción?", function(result){
		if(result)
        {
        	$.post("../ajax/afiliados.php?op=activar", {id_afiliado : id_afiliado}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}



init();

