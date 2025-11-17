  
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

function limpiar() {

  $("#id_desahucio").val("");
  $("#id_afiliado").val("");
  $("#desIdInt").val("");

  $("#nombreAfi").val("");
  $("#fechaReg").val("");
  $("#notas").val("");
  $("#fecha").val("");

  $("#desStatus").val("");
  $("#fechaRep").val("");
  $("#fechaNueG").hide();
  
}

function limpiarb() {

  $("#id_desahucio").val("");
  $("#id_afiliado").val("");
  $("#desIdInt").val("");

  $("#nombreAfi").val("");
  $("#notas").val("");
  $("#fecha").val("");
  $("#desStatus").val("");
  $("#fechaRep").val("");
  $("#fechaNueG").hide();
  
}

function limpiarc() {

  $("#id_desahucio").val("");
  $("#desIdInt").val("");

  $("#nombreAfi").val("");
  $("#notas").val("");
  $("#fecha").val("");
  $("#desStatus").val("");
  $("#fechaRep").val("");
  $("#fechaNueG").hide();
  
}


//Función para cargar el nuevo id del nuevo afiliado

//Función mostrar formulario
function mostrarform(flag)
{
  limpiarb();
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
    // $("#btnagregar").show();
    $("#btnagregar").hide();
  }
}

  //Función cancelar

function cancelarform() {
  
  limpiarb();
  mostrarform(false);
}

  // Función listar

function listar() {

  tabla=$('#tbllistado').dataTable( {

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
        url: '../ajax/desahucios.php?op=listar',
        type : "get",
        dataType : "json",
        error: function(e){
          console.log(e.responseText);
        }
      },
    "bDestroy": true,

    "iDisplayLength": 10,//Paginación

    }).DataTable();
}

//Función para guardar o editar

function guardaryeditar(e) {

  e.preventDefault(); //No se activará la acción predeterminada del evento

  $("#btnGuardar").prop("disabled",true);

  var formData = new FormData($("#formulario")[0]);

  $.ajax({
    url: "../ajax/desahucios.php?op=guardaryeditar",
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

  limpiarb();
}



function mostrar(id_desahucio) {
  
    // voy a AJAX

  $.post("../ajax/desahucios.php?op=mostrar",{id_desahucio : id_desahucio}, 

  function(data, status) {
    
    data = JSON.parse(data);    
    
    mostrarform(true);

    $("#id_desahucio").val(data.id_desahucio);
    $("#id_afiliado").val(data.id_afiliado);
    $("#desIdInt").val(data.des_idInt);

    $("#nombreAfi").val(data.nombre);
    
    $("#fecha").val(data.fecha);
    $("#desHora").val(data.des_hora);
    $("#notas").val(data.notas);
    $("#desStatus").val(data.des_status);


    $("#fechaRep").val(data.fechaRep);
    $("#fechaReg").val(data.fechaReg);
  })

}

  //Función para desactivar registros

function desactivar(id_desahucio) {
  bootbox.confirm("¿Está Seguro de desactivar el ingreso?", function(result){
    if(result)
        {
          $.post("../ajax/desahucios.php?op=desactivar", {id_desahucio : id_desahucio}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}

//Función para activar registros
function activar(id_desahucio) {
  bootbox.confirm("¿Está Seguro de activar el ingreso?", function(result){
    if(result)
        {
          $.post("../ajax/desahucios.php?op=activar", {id_desahucio : id_desahucio}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}


init();