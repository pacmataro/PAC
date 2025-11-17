var tabla;
var id;
var id = obtenerValorParametro('id_transaccion');

//Función que se ejecuta al inicio
function init() {
	$("#formulario").on("submit",function(e)
		{
			guardaryeditar(e);
		})
	if (!id) {
		mostrarform(false);
		listar();

		
	}else{
		listar();
		mostrarform(true);
		$("#id_transaccion").val(id);
	}
	
}

//Función limpiar
function limpiar()
{
	$("#id_egresos").val("");
	$("#concepto").val("");
	
	$("#metodo").val("");
	$("#recibo").val("");
	$("#monto").val("");
	$("#acumuEgresosN").val("");
	$("#acumuladoEgresos").val("");
	$("#saldoEgresosN").val("");
	$("#saldo").val("");
	$("#saldoN").val("");
	$("Disponible").val("");
	$("saldoNbDisponible").val("");
	$("fecha").val("");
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
		$("#btnEgDirecto").hide();
		$("#btnEgDirecto").prop("disabled",true);
	}
	else
	{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
		$("#btnEgDirecto").prop("disabled",true);
		$("#btnEgDirecto").hide();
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
	                title:'Comisiones',
            	},
            	{
	                extend: 'csvHtml5',
	                title:'Comisiones',
            	},
            	{
	                extend: 'pdf',
	                title:'Comisiones',
            	}
			],
		"ajax":
			{
				url: '../ajax/comisiones.php?op=listar',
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
		url: "../ajax/comisiones.php?op=guardaryeditar",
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



//Función para desactivar registros
function desactivar(id_movSamir)
{
	bootbox.confirm("¿Está Seguro de desactivar el egresos?", function(result){
		if(result)
        {
        	$.post("../ajax/comisiones.php?op=desactivar", {id_movSamir : id_movSamir}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

//Función para activar registros
function activar(id_movSamir)
{
	bootbox.confirm("¿Está Seguro de activar al egresos?", function(result){
		if(result)
        {
        	$.post("../ajax/comisiones.php?op=activar", {id_movSamir : id_movSamir}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}


//Función para bajar parámetros de la URL
function obtenerValorParametro(sParametroNombre) {
	var sPaginaURL = window.location.search.substring(1);
	 var sURLVariables = sPaginaURL.split('&');
	  for (var i = 0; i < sURLVariables.length; i++) {
	    var sParametro = sURLVariables[i].split('=');
	    if (sParametro[0] == sParametroNombre) {
	      return sParametro[1];
	    }
	  }
	 return null;
}

init();