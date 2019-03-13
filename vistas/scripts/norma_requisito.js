

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $("#imagenmuestra").hide();
}

function limpiar() {
  $("#idnorma_requisito").val("");$("#norma").val("");$("#descripcion_requisito").val("");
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
              title: "Norma_requisito"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/norma_requisito.php?op=listar",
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
      url: "../ajax/norma_requisito.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(datos) {
          console.log(datos.trim());
          if (datos==1) {
              swal("GUARDADO", "Sus datos han sido guardado", "success");
              mostrarform(false);
              tabla.ajax.reload();
          } else {
              swal("ERROR", "Revise los datos", "error");
              mostrarform(false);
              tabla.ajax.reload();
          }
      }
  });
  limpiar();
}

function mostrar(idnorma_requisito) {
  $.post("../ajax/norma_requisito.php?op=mostrar", { idnorma_requisito: idnorma_requisito }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#idnorma_requisito").val(data.idnorma_requisito);$("#norma").val(data.norma);$("#descripcion_requisito").val(data.descripcion_requisito);
  });
}

function desactivar(idnorma_requisito) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/norma_requisito.php?op=desactivar", { idnorma_requisito: idnorma_requisito }, function(e) {
                  if (e==1) {
                      swal("Desactivado", "Sus datos han sido Desactivados", "success");
                      mostrarform(false);
                      tabla.ajax.reload();
                  } else {
                      swal("ERROR", "Revise los datos", "error");
                      mostrarform(false);
                      tabla.ajax.reload();
                  }
              });
          } else {
          }
      });
}

function activar(idnorma_requisito) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/norma_requisito.php?op=activar", { idnorma_requisito: idnorma_requisito }, function(e) {
                  if (e==1) {
                      swal("Activado", "Sus datos han sido Desactivados", "success");
                      mostrarform(false);
                      tabla.ajax.reload();
                  } else {
                      swal("ERROR", "Revise los datos", "error");
                      mostrarform(false);
                      tabla.ajax.reload();
                  }
              });
          } else {}
      });
}
init();

