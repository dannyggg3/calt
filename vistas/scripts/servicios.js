

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $.post("../ajax/laboratorio.php?op=mostrarlaboratorio", function(r) {
        $("#laboratorio_idlaboratorio").html(r);
        $('#laboratorio_idlaboratorio').selectpicker('refresh');
    });
    $.post("../ajax/unidad.php?op=mostrarunidad", function(r) {
        $("#unidad_idunidad").html(r);
        $('#unidad_idunidad').selectpicker('refresh');
    });
    $.post("../ajax/tiempo_entrega.php?op=mostrartiempo_entrega", function(r) {
        $("#tiempo_entrega_idtiempo_entrega").html(r);
        $('#tiempo_entrega_idtiempo_entrega').selectpicker('refresh');
    });
    $.post("../ajax/precio_muestra.php?op=mostrarprecio_muestra", function(r) {
        $("#precio_muestra_idprecio_muestra").html(r);
        $('#precio_muestra_idprecio_muestra').selectpicker('refresh');
    });
    $.post("../ajax/tipo_muestra.php?op=mostrartipo_muestra", function(r) {
        $("#tipo_muestra_idtipo_muestra").html(r);
        $('#tipo_muestra_idtipo_muestra').selectpicker('refresh');
    });

    $("#imagenmuestra").hide();
}

function limpiar() {
  $("#idservicios").val("");$("#nombre").val("");
  $("#laboratorio_idlaboratorio").val("");
  $('#laboratorio_idlaboratorio').selectpicker('refresh');
  $("#unidad_idunidad").val("");
  $('#unidad_idunidad').selectpicker('refresh');
  $("#tiempo_entrega_idtiempo_entrega").val("");
  $('#tiempo_entrega_idtiempo_entrega').selectpicker('refresh');
  $("#precio_muestra_idprecio_muestra").val("");
  $('#precio_muestra_idprecio_muestra').selectpicker('refresh');
  $("#tipo_muestra_idtipo_muestra").val("");
  $('#tipo_muestra_idtipo_muestra').selectpicker('refresh');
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
              title: "Servicios"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/servicios.php?op=listar",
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
      url: "../ajax/servicios.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(datos) {
          if (datos) {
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

function mostrar(idservicios) {
  $.post("../ajax/servicios.php?op=mostrar", { idservicios: idservicios }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#idservicios").val(data.idservicios);
     $('#idservicios').selectpicker('refresh');
    $("#nombre").val(data.nombre);
     $('#nombre').selectpicker('refresh');
    $("#laboratorio_idlaboratorio").val(data.laboratorio_idlaboratorio);
     $('#laboratorio_idlaboratorio').selectpicker('refresh');
    $("#unidad_idunidad").val(data.unidad_idunidad);
    $("#tiempo_entrega_idtiempo_entrega").val(data.tiempo_entrega_idtiempo_entrega);
     $('#tiempo_entrega_idtiempo_entrega').selectpicker('refresh');
    $("#precio_muestra_idprecio_muestra").val(data.precio_muestra_idprecio_muestra);
     $('#precio_muestra_idprecio_muestra').selectpicker('refresh');
    $("#tipo_muestra_idtipo_muestra").val(data.tipo_muestra_idtipo_muestra);
     $('#tipo_muestra_idtipo_muestra').selectpicker('refresh');
  });
}

function desactivar(idservicios) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/servicios.php?op=desactivar", { idservicios: idservicios }, function(e) {
                  if (e) {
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

function activar(idservicios) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/servicios.php?op=activar", { idservicios: idservicios }, function(e) {
                  if (e) {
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

