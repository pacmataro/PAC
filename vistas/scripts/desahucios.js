  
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

  $("#desDemanda").val("");
  $("#desJuzgado").val("");
  $("#desNumJuzgado").val("");
  $("#desPobJuzgado").val("");
  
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

  $("#desDemanda").val("");
  $("#desJuzgado").val("");
  $("#desNumJuzgado").val("");
  $("#desPobJuzgado").val("");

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

  $("#desDemanda").val("");
  $("#desJuzgado").val("");
  $("#desNumJuzgado").val("");
  $("#desPobJuzgado").val("");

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

      "paging": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
      "paginType": "full_numbers",

      //"iDisplayLength": 5,    //Paginación

      "lengthChange": true,    
      "pageLength": 9,
      "lengthMenu": [ [10, 25, 50, -1], [10, 25, 50, "All"] ],
      
      "aProcessing": true,  //Activo el procesamiento del datatable
      "aServerSide": true,  //paginación y filtrado realizados por el servidor

      "columnDefs": [
        { "width": "1%", "targets": 0 },  // option
        { "width": "1%", "targets": 1 },  // n. desahucio
        { "width": "1%", "targets": 2 },  // no. afiliado
        { "width": "15%", "targets": 3 }, // nombre
        { "width": "1%", "targets": 4 },  // fecha
        { "width": "1%", "targets": 5 },  // hora
        { "width": "23%", "targets": 6 }, // notas
        { "width": "1%", "targets": 7 },   // estatus
        { "width": "19%", "targets": 8 }   // juzgado
      ],


      dom: 'Bfrtip',        //Definí elementos del control de tabla
      
      buttons: [  'copyHtml5', {
                  extend: 'excelHtml5',
                  title:'Desahucios_01',
                  exportOptions: {
                    columns: [ 3, 4, 5, 6, 7, 8]
                  },
                  
              }, {
                  extend: 'csvHtml5',
                  title:'Transacciones02',
              }, {
                  extend: 'pdfHtml5',
                  title:'PACC  Desahucios',
                  alignment: 'center',
                  orientation: 'landscape',
                  pageSize: 'A4',
                  exportOptions: {
                    columns: [ 2, 3, 4, 5, 6, 7, 8]
                  },
                                
                  customize: function (doc) {        
                    doc.defaultStyle.fontSize = 9;
                    doc.defaultStyle.alignment = 'center';
                    doc.pageMargins = [21,21,21,21];  // left, top, rigth, bottom
                    doc.content[1].table.widths = [
                      '5%',       // no. afiliado
                      '20%',      // nombre
                      '5%',       // fecha
                      '5%',       // hora
                      '20%',      // notas
                      '20%',      // estatus
                      '25%'       // juzgado
                      ];
                    
                  },

                  columns:[
                    {width: "1%"},
                    null,
                    null,
                    null
                  ]
                }, 
              'colvis'],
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


/*     "columnDefs": [ {
      "targets": -1,
      "data": null,
      "defaultContent": "<button>Click!</button>"
    } ]
 */

  }).DataTable();



      // creo un boton 
      
/*       $('#tbllistado').on( 'click', 'button', function () {
            var data = tabla.row( $(this).parents('tr') ).data();
            var texto= document.write(data[2] +"'s salary is: "+ data[ 3 ]);
            //alert( data[2] +"'s salary is: "+ data[ 3 ] );
            alert( texto );
        } );

 */

            // FILTRADO POR NO. AFILIADO
            // =========================

                /* Custom filtering function which will search data in column four between two values */
/*             $.fn.dataTable.ext.search.push(
                function( settings, data, dataIndex ) {
                    var min = parseInt( $('#min').val(), 10 );
                    var max = parseInt( $('#max').val(), 10 );
                    var age = parseFloat( data[2] ) || 0; // use data for the age column
            
                    if ( ( isNaN( min ) && isNaN( max ) ) ||
                        ( isNaN( min ) && age <= max ) ||
                        ( min <= age   && isNaN( max ) ) ||
                        ( min <= age   && age <= max ) )
                    {
                        return true;
                    }
                    return false;
                }
            );


            // Event listener to the two range filtering inputs to redraw on input
            $('#min, #max').keyup( function() {
              tabla.draw();
          } ); */
    
            // FIN FILTRADO POR NO. AFILIADO
            // =============================
            $.fn.dataTable.ext.search.push(
              function( settings, data, dataIndex ) {
                  var min, max, age, monto;

                  monto = new Date( $('#min').val());
                  //min = min.toLocaleDateString();
                  min= monto.getFullYear();
                  min= min + "-" + (monto.getMonth()+1);
                  min= min +"-"+ monto.getDate();
                  //console.log(min);
                  
                  min = Date.parse(min);
                  console.log(min);
                  
                  monto = new Date( $('#max').val() );
                  //max = max.toLocaleDateString();
                  max= monto.getFullYear();
                  max= max + "-" + (monto.getMonth()+1);
                  max= max +"-"+ monto.getDate();
                  max = Date.parse(max);
                  console.log(max);
                  
  
                  var date = new Date(data[4]); // use data for the age column
                 
                  age= date.getFullYear();
                  age= age + "-" + (date.getMonth()+1);
                  age= age + "-" + date.getDate();
                  age = Date.parse(age);
                  console.log("-age =" + age);

                  

                  if ( 
                      ( isNaN( min ) && isNaN( max )) ||
                      ( min === "" && max === "" ) ||
                      ( min === null && max === null ) ||
                      ( min === null && age <= max   ) ||
                      ( min <= age   && max === null ) ||
                      ( min <= age   && age <= max ) 
                      )
                  {
                      return true;
                  }
                  return false;
              }
          );


          // Event listener to the two range filtering inputs to redraw on input
          $('#min, #max').on('change', function() {
            tabla.draw();
        } );

            // FILTRADO POR FECHA AFILIADO
            // =========================





                /* Custom filtering function which will search data in column four between two values */

      
              // FIN FILTRADO POR FECHA AFILIADO
              // ===============================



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

    $("#desDemanda").val(data.des_demanda);
    $("#desJuzgado").val(data.des_juzgado);
    $("#desNumJuzgado").val(data.des_numjuzgado);
    $("#desPobJuzgado").val(data.des_pobjuzgado);
  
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