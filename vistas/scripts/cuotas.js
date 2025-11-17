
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
  $("#id_cuota").val("");
  $("#tipoAlta").val("");
  $("#id_afiliado").val("");
  $("#nomAfi").val("");
  $("#apAfi").val("");
  $("#fecAlt").val("");
  $("#ano").val("");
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
                  exportOptions: {
                    columns: [ 1,2, 3, 4,5,6,7,10 ]
                  }
              },
              {
                  extend: 'csvHtml5',
                  title:'Transacciones',
                  exportOptions: {
                    columns: [ 1,2, 3, 4,5,6,7,10 ]
                  }
              },
              {
                  extend: 'pdf',
                  title:'Transacciones',
                  exportOptions: {
                    columns: [ 1,2, 3, 4,5,6,7,10 ]
                  }
              },
                'colvis'
      ],
      columnDefs: [ {
            targets: -1,
            visible: false
        } ],
    "ajax":
      {
        url: '../ajax/cuotas.php?op=listar',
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
    url: "../ajax/cuotas.php?op=guardaryeditar",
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
function creaCuotMens(e)
{
  e.preventDefault(); //No se activará la acción predeterminada del evento
  $("#btnGuardar").prop("disabled",true);
  var formData = new FormData($("#formulario")[0]);

  $.ajax({
    url: "../ajax/cuotas.php?op=guardaryeditar",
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

function crearCuotasMensuales(){
  bootbox.confirm("¿Está Seguro de desactivar el transacción?", function(result){
   if(result)
      {
        var reg = /^[A-Z0-9._%+-]+@([A-Z0-9-]+.)+[A-Z]{2,4}$/i;
        var mesCuoMen = $('#mesCuoMen').val();
        var anoCuoMen = $('#anoCuoMen').val();
        var conCuoMen = $('#conCuoMen').val();
        if(mesCuoMen.trim() == '' ){
            alert('Indica el mes de las cuotas a generar.');
            $('#mesCuoMen').focus();
            return false;
        }else if(anoCuoMen.trim() == '' ){
            alert('Indica el año al que pertenece las cuotas a generar');
            $('#anoCuoMen').focus();
            return false;
        }else if(conCuoMen.trim() == '' ){
            alert('Indica el concepto por el que se generarán las cuotas.');
            $('#conCuoMen').focus();
            return false;
        }else{
            $.ajax({
                url: "../ajax/cuotas.php?op=crearCuotasMensuales",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                data:'contactFrmSubmit=1&mesCuoMen='+mesCuoMen+'&anoCuoMen='+anoCuoMen+'&conCuoMen='+conCuoMen,
                beforeSend: function () {
                    $('.submitBtn').attr("disabled","disabled");
                    $('.modal-body').css('opacity', '.5');
                },
                success:function(msg){
                    if(msg == 'ok'){
                        $('#mesCuoMen').val('');
                        $('#anoCuoMen').val('');
                        $('#conCuoMen').val('');
                        $('.statusMsg').html('<span style="color:green;">Se han dado de alta las cuotas a los afiliados. Puedes consultarlas en el módulo <strong>Cuotas</strong></p>');
                    }else{
                        $('.statusMsg').html('<span style="color:red;">Hubo algún error. <strong>las cuotas NO fueron registradas</strong></span>');
                    }
                    $('.submitBtn').removeAttr("disabled");
                    $('.modal-body').css('opacity', '');
                }
            });
        }
      }  
  })
}

function mostrar(id_cuota)
{
  

  $.post("../ajax/cuotas.php?op=mostrar",{id_cuota : id_cuota}, function(data, status)
  {
    data = JSON.parse(data);    
    mostrarform(true);
    $("#id_cuota").val(data.id_cuota);
    $("#id_afiliado").val(data.id_afiliado);
    $("#nomAfi").val(data.nombre);
    $("#apAfi").val(data.apPat);
    $("#tipoAlta").val(data.tipo);
    $("#fecAlt").val(data.fecha);
    $("#ano").val(data.ano);
    ano.readOnly = false;
    if (data.tipo=="Insc") {
      $("#monIns").val(data.monto);
    }else if (data.tipo=="Mens") {
      $("#monMes").val(data.monto); 
    }else if (data.tipo=="Regu") {
      $("#monMes").val(data.monto);
    }else if (data.tipo=="Cons") {
      $("#monCon").val(data.monto);
    } 
  })
}



//Función para desactivar registros
function desactivar(id_cuota)
{
  bootbox.confirm("¿Está Seguro de desactivar el transacción?", function(result){
    if(result)
        {
          $.post("../ajax/cuotas.php?op=desactivar", {id_cuota : id_cuota}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}

//Función para activar registros
function activar(id_cuota)
{
  bootbox.confirm("¿Está Seguro de activar al transacción?", function(result){
    if(result)
        {
          $.post("../ajax/cuotas.php?op=activar", {id_cuota : id_cuota}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}

function pagar(id_cuota)
{
  bootbox.confirm("¿Está Seguro de liquidar la cuota?", function(result){
    if(result)
        {
          $.post("../ajax/cuotas.php?op=pagar", {id_cuota : id_cuota}, function(e){
            bootbox.alert(e);
              tabla.ajax.reload();
          }); 
        }
  })
}


init();