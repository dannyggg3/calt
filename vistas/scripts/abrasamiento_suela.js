
var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
   // listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    listar();

}

$( "#tipo_cliente" ).change(function() {
    var tipo=$('#tipo_cliente').val();
    $.post("../ajax/abrasamiento_suela.php?op=mostrarSolicit&tipo="+tipo, function(r) {
        $("#id_cliente").html(r);
        $('#id_cliente').selectpicker('refresh');
    });

  });

  $( "#v1" ).change(function() {
   $('#v7').val($( "#v1" ).val());
   $('#v16').val($( "#v1" ).val());
   $('#v30').val($( "#v1" ).val());
  });

  $( "#v2" ).change(function() {
    $('#v10').val($( "#v2" ).val());
    $('#v22').val($( "#v2" ).val());
    $('#v33').val($( "#v2" ).val());
   });

   $( "#v3" ).change(function() {
    $('#v13').val($( "#v3" ).val());
    $('#v26').val($( "#v3" ).val());
    $('#v36').val($( "#v3" ).val());
   });

   $( "#v8" ).change(function() {
    $('#v17').val($( "#v8" ).val());
   });

   $( "#v11" ).change(function() {
    $('#v23').val($( "#v11" ).val());
   });

   $( "#v14" ).change(function() {
    $('#v27').val($( "#v14" ).val());
   });

function limpiar() {

}

function mostrarform(flag) {
  limpiar();
  if (flag) {
      $("#listadoregistros").hide();
      $("#formularioregistros").show();
      $("#btnGuardar").prop("disabled", false);
      $("#btnagregar").hide();
  } else {
      $("#listadoregistros").show();
      $("#formularioregistros").hide();
      $("#btnagregar").show();
  }
}

function cancelarform() {
  limpiar();
  mostrarform(false);
}

function listar() {
  tabla = $("#tbllistado").dataTable({
      "aProcessing": true, 
      "aServerSide": true, 
      dom: "Bfrtip", 
      buttons: [{
              extend: "pdfHtml5",
              title: "Usuario"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/abrasamiento_suela.php?op=listar",
          type: "get",
          dataType: "json",
          error: function(e) {
              console.log(e.responseText);
          }
      },
      "bDestroy": true,
      "iDisplayLength": 20, 
      "order": [
              [0, "desc"]
          ]
  }).DataTable();
}

function guardaryeditar(e) {
  e.preventDefault();
  $("#btnGuardar").prop("disabled", true);
  var formData = new FormData($("#formulario")[0]);
  $.ajax({
      url: "../ajax/abrasamiento_suela.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(datos) {
          if (datos==1) {
              swal("GUARDADO", "Sus datos han sido guardado", "success");
              mostrarform(false);
              listar();
          } else {
              swal("ERROR", "Revise los datos", "error");
              mostrarform(false);
              listar();
          }
      }
  });
  limpiar();
}

function mostrar(idusuario) {

   
   
}




init();

