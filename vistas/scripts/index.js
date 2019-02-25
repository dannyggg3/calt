var cont = 0;

function init() {
    $("#formulario").on("submit", function(e) {
        enviarDatos(e);
    });
}

function agrgarAtributo() {

    var fila = '<tr class="filas" id="fila' + cont + '">' +
        '<td> <button type="button" class="form-control btn btn-danger" onclick="eliminarDetalle(' + cont + ')">X</button> </td>' +
        '<td> <input type="text" class="form-control" id="atributos[]" name="atributos[]" required> </td>'+
        '<td><select class="form-control" id="tipoatributo[]" name="tipoatributo[]" required>'+
        '<option value="">--Seleccione--</option>'+
        '<option value="1">imagen</option>'+
        '<option value="2">input-text</option>'+
        '<option value="3">select</option>'+
        '<option value="4">input-number</option>'+
        '</select></td>'+
        '</tr>';
    cont++;
    $('#detalles').append(fila);
}

function eliminarDetalle(indice) {
$("#fila" + indice).remove();
}

function enviarDatos(e) {
e.preventDefault();
$("#btnGuardar").prop("disabled", true);
var formData = new FormData($("#formulario")[0]);
$.ajax({
    url: "../ajax/gen.php?op=generar",
    type: "POST",
    data: formData,
    contentType: false,
    processData: false,
    success: function(datos) {
        console.log(datos);
    }
});

}
init();