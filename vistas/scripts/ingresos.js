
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
  $("#afiliado").val("");
  $("#monIns").val("");
  $("#monMes").val("");
  $("#monCon").val("");
  $("#monTot").val("");
  
}

//Función para cargar el nuevo id del nuevo afiliado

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
        url: '../ajax/ingresos.php?op=listar',
        type : "get",
        dataType : "json",
        error: function(e){
          console.log(e.responseText);
        }
      },
    "bDestroy": true,
    "iDisplayLength": 10,//Paginación
    "order": [[ 1, "desc" ]]//Ordenar (columna, orden)

    }).DataTable();
}

//Función para guardar o editar

function guardaryeditar(e)
{
  e.preventDefault(); //No se activará la acción predeterminada del evento
  $("#btnGuardar").prop("disabled",true);
  var formData = new FormData($("#formulario")[0]);

  $.ajax({
    url: "../ajax/ingresos.php?op=guardaryeditar",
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
/*no se utilizará por el momento
function mostrar(id_ingreso)
{
  $.post("../ajax/ingresos.php?op=mostrar",{id_ingreso : id_ingreso}, function(data, status)
  {
    data = JSON.parse(data);    
    mostrarform(true);

    $("#id_tipo_transaccion").val(data.id_tipo_transaccion);
    

  })
}*/



//Función para desactivar registros
function desactivar(id_ingreso)
{
  bootbox.confirm("¿Está Seguro de desactivar el ingreso?", function(result){
    if(result)
        {
          $.post("../ajax/ingresos.php?op=desactivar", {id_ingreso : id_ingreso}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}

//Función para activar registros
function activar(id_ingreso)
{
  bootbox.confirm("¿Está Seguro de activar el ingreso?", function(result){
    if(result)
        {
          $.post("../ajax/ingresos.php?op=activar", {id_ingreso : id_ingreso}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}


init();