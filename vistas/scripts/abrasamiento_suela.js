
var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
   // listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $("#imagenmuestra").hide();

}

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

// function listar() {
//   tabla = $("#tbllistado").dataTable({
//       "aProcessing": true, 
//       "aServerSide": true, 
//       dom: "Bfrtip", 
//       buttons: [{
//               extend: "pdfHtml5",
//               title: "Usuario"
//           },
//           "copyHtml5",
//           "excelHtml5",
//           "csvHtml5"
//       ],
//       "ajax": {
//           url: "../ajax/usuario.php?op=listar",
//           type: "get",
//           dataType: "json",
//           error: function(e) {
//               console.log(e.responseText);
//           }
//       },
//       "bDestroy": true,
//       "iDisplayLength": 20, 
//       "order": [
//               [0, "desc"]
//           ]
//   }).DataTable();
// }

function guardaryeditar(e) {
  e.preventDefault();
  $("#btnGuardar").prop("disabled", true);
  var formData = new FormData($("#formulario")[0]);
  $.ajax({
      url: "../ajax/usuario.php?op=guardaryeditar",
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

