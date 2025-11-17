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
	
	$("#id_promotor").val("");
	$("#nombre").val("");
	$("#comision").val("");
	$("#cutilidad").val("");
	$("#comisionint").val("");
	$("#telefono").val("");
	$("#antesiva").val("");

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
	                title:'Promotores',
            	},
            	{
	                extend: 'csvHtml5',
	                title:'Promotores',
            	},
            	{
	                extend: 'pdf',
	                title:'Promotores',
            	}
			],
		"ajax":
			{
				url: '../ajax/promotores.php?op=listar',
				type : "get",
				dataType : "json",
				error: function(e){
					console.log(e.responseText);
				}
			},
		"bDestroy": true,
		"iDisplayLength": 5,//Paginación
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
		url: "../ajax/promotores.php?op=guardaryeditar",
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

function mostrar(id_promotor)
{
	$.post("../ajax/promotores.php?op=mostrar",{id_promotor : id_promotor}, function(data, status)
	{
		data = JSON.parse(data);		
		mostrarform(true);

		
 		$("#id_promotor").val(data.id_promotor);
		$("#nombre").val(data.nombre);
		$("#comision").val(data.comision);
 		$("#cutilidad").val(data.cutilidad);
 		$("#comisionint").val(data.comisionint);
		$("#telefono").val(data.telefono);
		$("#antesiva").val(data.antesiva);

 	})
}

//Función para desactivar registros
function desactivar(id_promotor)
{
	bootbox.confirm("¿Está Seguro de desactivar el promotor?", function(result){
		if(result)
        {
        	$.post("../ajax/promotores.php?op=desactivar", {id_promotor : id_promotor}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}

//Función para activar registros
function activar(id_promotor)
{
	bootbox.confirm("¿Está Seguro de activar al promotor?", function(result){
		if(result)
        {
        	$.post("../ajax/promotores.php?op=activar", {id_promotor : id_promotor}, function(e){
        		bootbox.alert(e);
	            tabla.ajax.reload();
        	});	
        }
	})
}


init();