

var tabla;

function inico() {
   // console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $("#imagenmuestra").hide();

   
}

function limpiar() {
    //$ "#" jquery llamas a las cajas de dexto por el id
  $("#idcliente").val("");
  $("#cedula_cliente").val("");
  $("#codigo_cliente").val("");
  $("#nombre_cliente").val("");
  $("#telefono_cliente").val("");
  $("#ciudad_cliente").val("");
  $("#direccion_cliente").val("");
  $("#cargo_cliente").val("");
  $("#email_cliente").val("");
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

//data table

function listar() {
  tabla = $("#tbllistado").dataTable({
    responsive:true,
      "aProcessing": true, 
      "aServerSide": true, 
      dom: "Bfrtip", 
      buttons: [{
              extend: "pdfHtml5",
              title: "Cliente"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
     //ajax metodo post ara cojes los datos pero envio por get la variable op
      "ajax": {
          url: "../ajax/cliente.php?op=listar",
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
      url: "../ajax/cliente.php?op=guardaryeditar",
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

function mostrar(idcliente) {
  $.post("../ajax/cliente.php?op=mostrar", { idcliente: idcliente }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    $("#idcliente").val(data.idcliente);
    $("#cedula_cliente").val(data.cedula_cliente);
    $("#codigo_cliente").val(data.codigo_cliente);$("#nombre_cliente").val(data.nombre_cliente);$("#telefono_cliente").val(data.telefono_cliente);$("#ciudad_cliente").val(data.ciudad_cliente);$("#direccion_cliente").val(data.direccion_cliente);$("#cargo_cliente").val(data.cargo_cliente);$("#email_cliente").val(data.email_cliente);
  });
}

function desactivar(idcliente) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/cliente.php?op=desactivar", { idcliente: idcliente }, function(e) {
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

function activar(idcliente) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/cliente.php?op=activar", { idcliente: idcliente }, function(e) {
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
inico();

