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
}

function limpiar() {
  $("#idservicios").val("");$("#nombre").val("");$("#laboratorio_idlaboratorio").val("");$("#unidad_idunidad").val("");$("#tiempo_entrega_idtiempo_entrega").val("");$("#precio_muestra_idprecio_muestra").val("");$("#tipo_muestra_idtipo_muestra").val("");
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

    console.log($("#laboratorio_idlaboratorio").val());
    console.log( $("#unidad_idunidad").val());
    console.log( $("#tiempo_entrega_idtiempo_entrega").val());
    console.log($("#precio_muestra_idprecio_muestra").val());
    console.log( $("#tipo_muestra_idtipo_muestra").val());
   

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
    $("#idservicios").val(data.idservicios);$("#nombre").val(data.nombre);$("#laboratorio_idlaboratorio").val(data.laboratorio_idlaboratorio);$("#unidad_idunidad").val(data.unidad_idunidad);$("#tiempo_entrega_idtiempo_entrega").val(data.tiempo_entrega_idtiempo_entrega);$("#precio_muestra_idprecio_muestra").val(data.precio_muestra_idprecio_muestra);$("#tipo_muestra_idtipo_muestra").val(data.tipo_muestra_idtipo_muestra);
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

function listarMetodo() {

    console.log("listar aaa");
        tabla = $('#metodoEnsayo').dataTable({
            "aProcessing": true, 
            "aServerSide": true,
            dom: 'Bfrtip', 
            buttons: [

            ],
            "ajax": {
                url: '../ajax/metodo_ensayo.php?op=listarServicios',
                type: "get",
                dataType: "json",
                error: function(e) {
                    console.log(e.responseText);
                }
            },
            "bDestroy": true,
            "iDisplayLength": 50,
            "order": [
                    [0, "desc"]
                ] 
        }).DataTable();

}
var cont = 0;
var vME = new Array();

var bME=false;

function agregarMetodoEnsayo(id, metodo) {
    
    if(vME.includes(id))
    {
        swal("INCORRECTO", "Ya se ingreso el método", "error");
       
    }else{
        var fila = '<tr class="filas" id="fila' + cont + '">' +
        '<td> <button type="button" class="btn btn-danger" onclick="eliminarMetodoEnsayo(' + cont + ')">X</button> </td>' +
        '<td> <input type="hidden" name="idmetodo_ensayo[]" id="idmetodo_ensayo[]" value="' + id + '" >' + metodo + '</td>' +
        '</tr>';
        cont++;

    $('#detallesMetodoEnsayo').append(fila);
    vME.push(id); 
    console.log(vME);
    } 
}

function eliminarMetodoEnsayo(indice) {
    $("#fila" + indice).remove();
    vME[indice]=0;
   
}


function listarRequi() {

    console.log("listar aaa");
        tabla = $('#metodoRequici').dataTable({
            "aProcessing": true, 
            "aServerSide": true,
            dom: 'Bfrtip', 
            buttons: [

            ],
            "ajax": {
                url: '../ajax/norma_requisito.php?op=listarRequi',
                type: "get",
                dataType: "json",
                error: function(e) {
                    console.log(e.responseText);
                }
            },
            "bDestroy": true,
            "iDisplayLength": 50,
            "order": [
                    [0, "desc"]
                ] 
        }).DataTable();
}

var cont2 = 0;
var vME2 = new Array();
function agregarRequici(id, requi) {
    
    if(vME2.includes(id))
    {
        swal("INCORRECTO", "Ya se ingreso el método", "error");
       
    }else{
        var fila = '<tr class="filas" id="fila2' + cont2 + '">' +
        '<td> <button type="button" class="btn btn-danger" onclick="eliminarRequi(' + cont2 + ')">X</button> </td>' +
        '<td> <input type="hidden" name="idnorma_requisito[]" id="idnorma_requisito[]" value="' + id + '" >' + requi + '</td>' +
        '</tr>';
        cont2++;

    $('#detallesRequicitos').append(fila);
    vME2.push(id); 
    console.log(vME2);
    } 
}

function eliminarRequi(indice) {
    $("#fila2" + indice).remove();
    vME2[indice]=0;
   
}

init();

