var tabla;

//Función que se ejecuta al inicio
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
	$("#_1000").val("");
	$("#_500").val("");
	$("#_200").val("");
	$("#_100").val("");
	$("#_50").val("");
	$("#_20").val("");
	$("#total").val("");
	$("#fecha").val("");
	$("#id_conteo").val("");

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
				'excelHtml5',
				'csvHtml5',
				'pdf'
			],
		"ajax":
			{
				url: '../ajax/conteo.php?op=listar',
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
		url: "../ajax/conteo.php?op=guardaryeditar",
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

function mostrar(id_conteo)
{
	$.post("../ajax/conteo.php?op=mostrar",{id_conteo : id_conteo}, function(data, status)
	{
		data = JSON.parse(data);		
		mostrarform(true);

		$("#_1000").val(data._1000);
		$("#_500").val(data._500);
		$("#_200").val(data._200);
		$("#_100").val(data._100);
		$("#_50").val(data._50);
		$("#_20").val(data._20);
		$("#total").val(data.total);
		$("#fecha").val(data.fecha);
 		$("#id_conteo").val(data.id_conteo);

 	})
}
//Función para desactivar registros
function desactivar(id_conteo)
{
	bootbox.confirm("¿Está Seguro de desactivar el conteo?", function(result){
		if(result)
        {
        	$.post("../ajax/promotores.php?op=desactivar", {id_conteo : id_conteo}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

//Función para activar registros
function activar(id_conteo)
{
	bootbox.confirm("¿Está Seguro de activar al conteo?", function(result){
		if(result)
        {
        	$.post("../ajax/promotores.php?op=activar", {id_conteo : id_conteo}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}


init();