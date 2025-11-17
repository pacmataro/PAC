var tabla;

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
	$("#nombre").val("");
	$("#rfc").val("");
	$("#email").val("");
	$("#id_cliente").val("");
	$("#ncomercial").val("");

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
	                title:'RazonesSociales',
            	},
            	{
	                extend: 'csvHtml5',
	                title:'RazonesSociales',
            	},
            	{
	                extend: 'pdf',
	                title:'RazonesSociales',
            	}
			],
		"ajax":
			{
				url: '../ajax/rsociales.php?op=listar',
				type : "get",
				dataType : "json",
				error: function(e){
					console.log(e.responseText);
				}
			},
		"bDestroy": true,
		"iDisplayLength": 8,//Paginación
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
		url: "../ajax/rsociales.php?op=guardaryeditar",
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

function mostrar(id_rsocial)
{
	$.post("../ajax/rsociales.php?op=mostrar",{id_rsocial : id_rsocial}, function(data, status)
	{
		data = JSON.parse(data);		
		mostrarform(true);

		$("#nombre").val(data.nombre);
		$("#rfc").val(data.rfc);
		$("#email").val(data.email);
		$("#id_cliente").val(data.id_cliente);
		$("#ncomercial").val(data.ncomercial);

 	})
}

//Función para desactivar registros
function desactivar(id_rsocial)
{
	bootbox.confirm("¿Está Seguro de desactivar el cliente?", function(result){
		if(result)
        {
        	$.post("../ajax/rsociales.php?op=desactivar", {id_rsocial : id_rsocial}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

//Función para activar registros
function activar(id_rsocial)
{
	bootbox.confirm("¿Está Seguro de activar al cliente?", function(result){
		if(result)
        {
        	$.post("../ajax/rsociales.php?op=activar", {id_rsocial : id_rsocial}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}


init();