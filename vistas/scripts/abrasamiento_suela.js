
var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
   // listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    listar();

    $("#v18").val(0);
    $("#v24").val(0);
    $("#v28").val(0);
    $("#v19").val(0);
    $("#v20").val(0);
    $("#v31").val(0);
    $("#v32").val(0);
    $("#v34").val(0);
    $("#v35").val(0);
    $("#v37").val(0);
    $("#v37").val(0);
    $("#v39").val(0);
    $("#v40").val(0);
    $("#v41").val(0);
    $("#v42").val(0);
    $("#v43").val(0);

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

//DENSIDAD INDIVIDAL

$("#mafinal1").change(function() {
    var minicial=parseFloat($("#v9").val());
    var mfinal=parseFloat($("#mafinal1").val());

    var maPro=parseFloat($("#maPro1").val());
    var maAga=parseFloat($("#maAga1").val());

    var pres=parseFloat((minicial/(maPro-maAga))*1).toFixed(3);
  
    
    
    $("#v21").val($("#mafinal1").val());
    $('#v18').val(pres);

    //DENSIDAD PROMEDIO
       var p1=parseFloat($("#v18").val());
       var p2=parseFloat($("#v24").val());
       var p3=parseFloat($("#v28").val());
       var pres=parseFloat((p1+p2+p3)/3).toFixed(3);

    $('#v19').val(pres);
});

$("#mafinal2").change(function() {
    var minicial=parseFloat($("#v12").val());
    var mfinal=parseFloat($("#mafinal2").val());

    var maPro=parseFloat($("#maPro2").val());
    var maAga=parseFloat($("#maAga2").val());

    var pres=parseFloat((minicial/(maPro-maAga))*1).toFixed(3);

    $("#v25").val($("#mafinal2").val());
    $('#v24').val(pres);

    //DENSIDAD PROMEDIO
    var p1=parseFloat($("#v18").val());
       var p2=parseFloat($("#v24").val());
       var p3=parseFloat($("#v28").val());
       var pres=parseFloat((p1+p2+p3)/3).toFixed(3);

    $('#v19').val(pres);
});

$("#mafinal3").change(function() {
    var minicial=parseFloat($("#v15").val());
    var mfinal=parseFloat($("#mafinal3").val());

    var maPro=parseFloat($("#maPro3").val());
    var maAga=parseFloat($("#maAga3").val());

    var pres=parseFloat((minicial/(maPro-maAga))*1).toFixed(3);
   
    $("#v29").val($("#mafinal3").val());
    $('#v28').val(pres);

    //DENSIDAD PROMEDIO
       var p1=parseFloat($("#v18").val());
       var p2=parseFloat($("#v24").val());
       var p3=parseFloat($("#v28").val());
       var pres=parseFloat((p1+p2+p3)/3).toFixed(3);

    $('#v19').val(pres);
});

//CALCULO REISTENCOIA DE LA ABRASION
function calResisAbra(){

    //TABLA 1
    var mInicial=parseFloat($("#v9").val());
    var mFinal=parseFloat($("#mafinal1").val());
    var maguaProbeta=parseFloat($("#maPro1").val());
    var mAgua=parseFloat($("#maAga1").val());
    var variable=parseFloat($("#variabl1").val());
    var denIndi=parseFloat($("#v18").val());
    var Avreal=parseFloat(((mInicial-mFinal)*(200))/((denIndi*variable))).toFixed(3);
    var Iar= parseFloat(((denIndi*variable)/(mInicial-mFinal))*100).toFixed(3);
    $('#v31').val(Avreal);
    $('#v32').val(Iar);

    //TABLA 2
    var mInicial=parseFloat($("#v12").val());
    var mFinal=parseFloat($("#mafinal2").val());
    var maguaProbeta=parseFloat($("#maPro2").val());
    var mAgua=parseFloat($("#maAga2").val());
    var variable=parseFloat($("#variabl2").val());
    var denIndi=parseFloat($("#v24").val());
    var Avreal=parseFloat(((mInicial-mFinal)*(200))/((denIndi*variable))).toFixed(3);
    var Iar= parseFloat(((denIndi*variable)/(mInicial-mFinal))*100).toFixed(3);
    $('#v34').val(Avreal);
    $('#35').val(Iar);

    //TABLA 3
    var mInicial=parseFloat($("#v14").val());
    var mFinal=parseFloat($("#mafinal3").val());
    var maguaProbeta=parseFloat($("#maPro3").val());
    var mAgua=parseFloat($("#maAga3").val());
    var variable=parseFloat($("#variabl3").val());
    var denIndi=parseFloat($("#v28").val());
    var Avreal=parseFloat(((mInicial-mFinal)*(200))/((denIndi*variable))).toFixed(3);
    var Iar= parseFloat(((denIndi*variable)/(mInicial-mFinal))*100).toFixed(3);
    $('#v37').val(Avreal);
    $('#38').val(Iar);

}










init();

