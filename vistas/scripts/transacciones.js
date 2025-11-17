
//Función que se ejecuta al inicio.
function init() {
	mostrarform(false);
	listar();

	$("#formulario").on("submit",function(e)
	{
		guardaryeditar(e);
	})
}

//Función limpiar
function limpiar()
{
	$("#tipoAlta").val("");
	$("#fecAlt").val("");
	$("#afiNom").val("");
	$("#apPat").val("");
	$("#apMat").val("");
	$("#afiId").val("");
	$("#numId").val("");
	$("#sex").val("");
	$("#eCiv").val("");
	$("#emp").val("");
	$("#afiEsc").val("");
	$("#afiEst").val("");
	$("#afiTel").val("");
	$("#afiCel").val("");
	$("#afiMai").val("");
	$("#extSit").val("");
	$("#indSit").val("");
}

//Función mostrar formulario
function mostrarform(flag)
{
	limpiar();
	if (flag)
	{
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
	}
	else
	{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
	}
}

//Función cancelar
function cancelarform()
{
	limpiar();
	mostrarform(false);
}

//Función listar
function listar()
{
	tabla=$('#tbllistado').dataTable(
		{
			"aProcessing": true,//Activo el procesamiento del datatable
			"aServerSide": true,//paginación y filtrado realizados por el servidor
			dom: 'Bfrtip',//Definí elementos del control de tabla
			buttons: [
				'copyHtml5',
				{
	                extend: 'excelHtml5',
	                title:'Transacciones',
            	},
            	{
	                extend: 'csvHtml5',
	                title:'Transacciones',
            	},
            	{
	                extend: 'pdf',
	                title:'Transacciones',
            	}
			],
		"ajax":
			{
				url: '../ajax/transacciones.php?op=listar',
				type : "get",
				dataType : "json",
				error: function(e){
					console.log(e.responseText);
				}
			},
		"bDestroy": true,
		"iDisplayLength": 10,//Paginación
		"order": [[ 0, "desc" ]]//Ordenar (columna, orden)

		}).DataTable();
}

//Función para guardar o editar

function guardaryeditar(e)
{
	e.preventDefault(); //No se activará la acción predeterminada del evento
	$("#btnGuardar").prop("disabled",true);
	var formData = new FormData($("#formulario")[0]);

	$.ajax({
		url: "../ajax/transacciones.php?op=guardaryeditar",
	    type: "POST",
	    data: formData,
	    contentType: false,
	    processData: false,

	    success: function(datos)
	    {                    
	          bootbox.alert(datos);	          
	          mostrarform(false);
	          tabla.ajax.reload();
	    }

	});
	limpiar();
}

function mostrar(id_transaccion)
{
	$.post("../ajax/transacciones.php?op=mostrar",{id_transaccion : id_transaccion}, function(data, status)
	{
		data = JSON.parse(data);		
		mostrarform(true);

		$("#id_tipo_transaccion").val(data.id_tipo_transaccion);
		$("#id_rsocial").val(data.id_rsocial);
		$("#id_promotor").val(data.id_promotor);
		$("#rfc").val(data.rfc);
		$("#concepto").val(data.concepto);
		$("#subtotal").val(data.subtotal);
		$("#monto").val(data.monto);
		$("#numFactura").val(data.numFactura);
		$("#id_usuario").val(data.id_usuario);
		$("#fecha").val(data.fecha);
		$("#id_cliente").val(data.id_cliente);
		$("#efectivo").val(data.efectivo);
		$("#transferencia").val(data.transferencia);
		$("#acumuladoIngresos").val(data.acumuladoIngresos);
		$("#saldoIngresos").val(data.saldoIngresos);
		$("#saldoPuebla").val(data.saldoPuebla);
		$("#acumuladoEgresos").val(data.acumuladoEgresos);
		$("#saldoEgresos").val(data.saldoEgresos);
		$("#saldoComision").val(data.saldoComision);
		$("#saldoUtilidad").val(data.saldoUtilidad);
		$("#saldoFondeo").val(data.saldoFondeo);

 	})
}

//Función para desactivar registros
function desactivar(id_transaccion)
{
	bootbox.confirm("¿Está Seguro de desactivar el transacción?", function(result){
		if(result)
        {
        	$.post("../ajax/transacciones.php?op=desactivar", {id_transaccion : id_transaccion}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

//Función para activar registros
function activar(id_transaccion)
{
	bootbox.confirm("¿Está Seguro de activar al transacción?", function(result){
		if(result)
        {
        	$.post("../ajax/transacciones.php?op=activar", {id_transaccion : id_transaccion}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}


init();