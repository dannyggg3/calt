

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $.post("../ajax/solicitud_empresa.php?op=mostrarDelegado", function(r) {
        $("#usuario_idusuario").html(r);
        $('#usuario_idusuario').selectpicker('refresh');
    });
}

function limpiar() {
  $("#iddelagar_solicitud").val("");
  $("#usuario_idusuario").val("");
  $("#usuario_idusuario").selectpicker('refresh');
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
              title: "Delagar_solicitud"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/delagar_solicitud.php?op=listar",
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
      url: "../ajax/delagar_solicitud.php?op=guardaryeditar",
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
             // listar();
          }
      }
  });
  limpiar();
}

function mostrar(iddelagar_solicitud) {
  $.post("../ajax/delagar_solicitud.php?op=mostrar", { iddelagar_solicitud: iddelagar_solicitud }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#iddelagar_solicitud").val(data.iddelagar_solicitud);
    $("#usuario_idusuario").val(data.usuario_idusuario);
    $("#usuario_idusuario").selectpicker('refresh');
  });
}

function desactivar(iddelagar_solicitud) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/delagar_solicitud.php?op=desactivar", { iddelagar_solicitud: iddelagar_solicitud }, function(e) {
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

function activar(iddelagar_solicitud) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/delagar_solicitud.php?op=activar", { iddelagar_solicitud: iddelagar_solicitud }, function(e) {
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

