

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
  $("#idusuario").val("");$("#nombre_usuario").val("");$("#cedula_usuario").val("");$("#telefono_usuario").val("");$("#ciudad_usuario").val("");$("#direccion_usuario").val("");$("#email_usuario").val("");$("#tipo_usuario").val("");$("#clave_usuario").val("");$("#imagenactual").val("");$("#imagenmuestra").attr("src", "");$("#imagenmuestra").hide();$("#imagen").val("");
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
          url: "../ajax/usuario.php?op=listar",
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
      url: "../ajax/usuario.php?op=guardaryeditar",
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

function mostrar(idusuario) {
  $.post("../ajax/usuario.php?op=mostrar", { idusuario: idusuario }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#idusuario").val(data.idusuario);$("#nombre_usuario").val(data.nombre_usuario);$("#cedula_usuario").val(data.cedula_usuario);$("#telefono_usuario").val(data.telefono_usuario);$("#ciudad_usuario").val(data.ciudad_usuario);$("#direccion_usuario").val(data.direccion_usuario);$("#email_usuario").val(data.email_usuario);$("#tipo_usuario").val(data.tipo_usuario);$("#clave_usuario").val(data.clave_usuario);$("#imagenmuestra").show();$("#imagenmuestra").attr("src", "../files/usuario/" + data.imagen);$("#imagenactual").val(data.imagen);
  });
}

function desactivar(idusuario) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/usuario.php?op=desactivar", { idusuario: idusuario }, function(e) {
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

function activar(idusuario) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/usuario.php?op=activar", { idusuario: idusuario }, function(e) {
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

