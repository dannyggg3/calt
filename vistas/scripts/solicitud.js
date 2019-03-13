

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $.post("../ajax/cliente.php?op=mostrarcliente", function(r) {
        $("#cliente_idcliente").html(r);
        $('#cliente_idcliente').selectpicker('refresh');
    });
}

function limpiar() {
  $("#idsolicitud").val("");$("#numero_solicitud").val("");$("#numero_orden_trabajo_solicitud").val("");$("#fecha_solicitud").val("");$("#tipo_cliente_solicitud").val("");$("#observaciones").val("");$("#forma_de_pago").val("");$("#fecha_estimada_solicitud").val("");$("#usuario_idusuario").val("");$("#cliente_idcliente").val("");$("#total_solicitud").val("");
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
              title: "Solicitud"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/solicitud.php?op=listar",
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
      url: "../ajax/solicitud.php?op=guardaryeditar",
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

function mostrar(idsolicitud) {
  $.post("../ajax/solicitud.php?op=mostrar", { idsolicitud: idsolicitud }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#idsolicitud").val(data.idsolicitud);$("#numero_solicitud").val(data.numero_solicitud);$("#numero_orden_trabajo_solicitud").val(data.numero_orden_trabajo_solicitud);$("#fecha_solicitud").val(data.fecha_solicitud);$("#tipo_cliente_solicitud").val(data.tipo_cliente_solicitud);$("#observaciones").val(data.observaciones);$("#forma_de_pago").val(data.forma_de_pago);$("#fecha_estimada_solicitud").val(data.fecha_estimada_solicitud);$("#usuario_idusuario").val(data.usuario_idusuario);$("#cliente_idcliente").val(data.cliente_idcliente);$("#total_solicitud").val(data.total_solicitud);
  });
}

function desactivar(idsolicitud) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/solicitud.php?op=desactivar", { idsolicitud: idsolicitud }, function(e) {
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

function activar(idsolicitud) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/solicitud.php?op=activar", { idsolicitud: idsolicitud }, function(e) {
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

