

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $.post("../ajax/empresa.php?op=mostrarempresa", function(r) {
        $("#empresa_idempresa").html(r);
        $('#empresa_idempresa').selectpicker('refresh');
    });

    $.post("../ajax/solicitud_empresa.php?op=mostrarDelegado", function(r) {
        $("#id_delegado").html(r);
        $('#id_delegado').selectpicker('refresh');
    });

}

function limpiar() {

    //Obtenemos la fecha actual
    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + (month) + "-" + (day);
    $('#fecha_solicitud').val(today);


  $("#tipo_documento").selectpicker();
  $("#idsolicitud_empresa").val("");
  $("#numero_solicitud").val("");
  $("#numero_orden_trabajo_solicitud").val("");
  $("#tipo_cliente_solicitud").val("");
  $("#observaciones").val("");
  $("#observaciones_cliente").val("");
  $("#forma_de_pago").val("");
  $("#fecha_estimada_solicitud").val("");
  $("#usuario_idusuario").val("");
  $("#empresa_idempresa").val("");
  $("#empresa_idempresa").selectpicker('refresh');
  //$("#total_solicitud").val("");

  $("#id_delegado").val("");
  $("#id_delegado").selectpicker('refresh');
  
 
  $(".filas").remove();
  
  $("#iva1").val("");
  $("#total").val("");
  $("#subtotal1").val("");


  $("#subtotal_compra").html("$/. 0");
  $("#iva_compra").html("$/. 0");
  $("#total_compra").html("$/. 0");

}

function mostrarform(flag) {
  limpiar();
  if (flag) {
      $("#listadoregistros").hide();
      $("#formularioregistros").show();
      $("#btnGuardar").hide();
      $("#btnagregar").hide();
      $("#btnAgrearServicio").show();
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
          url: "../ajax/solicitud_empresa.php?op=listar",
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

function listarservicios() {
    console.log("listar");
    
    tabla = $("#tblservicios").dataTable({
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
            url: "../ajax/solicitud_empresa.php?op=listarEnsayo",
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
      url: "../ajax/solicitud_empresa.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(datos) {
          if (datos>1) {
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

function mostrar(idsolicitud_empresa) {

   

  $.post("../ajax/solicitud_empresa.php?op=mostrar", { idsolicitud_empresa: idsolicitud_empresa }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
      $("#btnAgrearServicio").hide();
    $("#idsolicitud_empresa").val(data.idsolicitud_empresa);
    $("#numero_solicitud").val(data.numero_solicitud);
    $("#numero_orden_trabajo_solicitud").val(data.numero_orden_trabajo_solicitud);
    $("#fecha_solicitud").val(data.fecha_solicitud);
    $("#tipo_cliente_solicitud").val(data.tipo_cliente_solicitud);
    $("#observaciones").val(data.observaciones);
    $("#observaciones_cliente").val(data.observaciones_cliente);
    $("#forma_de_pago").val(data.forma_de_pago);
    $("#fecha_estimada_solicitud").val(data.fecha_estimada_solicitud);
    $("#usuario_idusuario").val(data.usuario_idusuario);
    $("#empresa_idempresa").val(data.empresa_idempresa);
    $("#empresa_idempresa").selectpicker('refresh');
    $("#total_solicitud").val(data.total_solicitud);

    $("#subtotal_compra").html("$/. "+data.subtotal);
    $("#iva_compra").html("$/. "+data.iva);
    $("#total_compra").html("$/. "+data.total_solicitud);


 $.post("../ajax/solicitud_empresa.php?op=listarDetalle&id=" + idsolicitud_empresa, function(r) {
        $("#detalles").html(r);
    });


  });
}

function desactivar(idsolicitud_empresa) {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/solicitud_empresa.php?op=desactivar", { idsolicitud_empresa: idsolicitud_empresa }, function(e) {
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

function activar(idsolicitud_empresa) {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/solicitud_empresa.php?op=activar", { idsolicitud_empresa: idsolicitud_empresa }, function(e) {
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
var impuesto = 12;
var cont = 0;
var detalles = 0;
$("#btnGuardar").hide();

function agregarEnsayo(idservicio, servicio, precio) {

    var cantidad = 1;
  

    if (idservicio != "") {

        var subtotal = cantidad * precio;

        var fila = '<tr class="filas" id="fila' + cont + '">' +
            '<td> <button type="button" class="btn btn-danger" onclick="eliminarDetalle(' + cont + ')">X</button> </td>' +
            '<td> <input type="hidden" name="servicios_idservicios[]" id="servicios_idservicios[]" value="' + idservicio + '" >' + servicio + '</td>' +
            '<td> <input type="text" name="descripcion_solicitud_ensayo[]" id="descripcion_solicitud_ensayo[]"  value="" ></td>' +
            '<td> <input type="text" name="marca_solicitud_ensayo[]" id="marca_solicitud_ensayo[]"  value="" ></td>' +           
            '<td> <input type="number" name="cantidad_muestra[]" id="cantidad_muestra[]"  value="1" > </td>' +         
            '<td> <input type="number" name="cantidad[]" id="cantidad[]" onchange="modificarSubtotales()"  value="' + cantidad + '" > </td>' +
            '<td> <input type="number" name="precio[]" id="precio[]" onchange="modificarSubtotales()" value="' + precio + '"> </td>' +
            '<td> <span name="subtotal" id="subtotal' + cont + '">' + subtotal + '</span> </td>' +
            '<td> <a  onclick="modificarSubtotales()" class="btn btn-info btn-sm "><i class="entypo-arrows-ccw"></i></a></td>' +
            '</tr>';
        cont++;
        detalles++;

        $('#detalles').append(fila);
        modificarSubtotales();

    } else {
        alert("Error al ingresar el detalle , revisar los datos");
    }
}

function modificarSubtotales() {

    console.log("modificar subtotales");
    var cant = document.getElementsByName("cantidad[]");
    var prec = document.getElementsByName("precio[]");
    var sub = document.getElementsByName("subtotal");

    for (var i = 0; i < cant.length; i++) {
        var inpC = cant[i];
        var inpP = prec[i];
        var inpS = sub[i];

        inpS.value = (inpC.value * inpP.value);

        document.getElementsByName("subtotal")[i].innerHTML = inpS.value;

        console.log(inpS.value);
    }

    calcularTotales();
}

function calcularTotales() {

    var subt = document.getElementsByName("subtotal");

    var total = 0.0;

    for (var i = 0; i < subt.length; i++) {
        total += document.getElementsByName("subtotal")[i].value;
    }

    var ivacompra = (12 * total) / 100;

    $("#subtotal_compra").html("$/. " + total.toFixed(2));

    $("#iva_compra").html("$/. " + ivacompra.toFixed(2));

    var totalcomprah = parseFloat(total) + parseFloat(ivacompra);

    $("#total_compra").html("$/. " + totalcomprah.toFixed(2));


    $("#iva1").val(ivacompra.toFixed(2));
    $("#total").val(totalcomprah.toFixed(2));
    $("#subtotal1").val(total.toFixed(2));


    evaluar();
}

function evaluar() {
    if (detalles > 0) {
        $("#btnGuardar").show();
    } else {
        $("#btnGuardar").hide();
        cont = 0;

    }


}

function eliminarDetalle(indice) {
    $("#fila" + indice).remove();
    calcularTotales();
    detalles = detalles - 1;
}

init();

