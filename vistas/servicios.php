
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">servicios <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>nombre</th><th>laboratorio_idlaboratorio</th><th>unidad_idunidad</th><th>tiempo_entrega_idtiempo_entrega</th><th>precio_muestra_idprecio_muestra</th><th>tipo_muestra_idtipo_muestra</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>nombre</th><th>laboratorio_idlaboratorio</th><th>unidad_idunidad</th><th>tiempo_entrega_idtiempo_entrega</th><th>precio_muestra_idprecio_muestra</th><th>tipo_muestra_idtipo_muestra</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO servicios</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group">
    <input type="hidden" name="idservicios" id="idservicios">
  </div><div class="form-group">
         <label for="nombre">SERVICIO</label>
         <input type="text" class="form-control" id="nombre" name="nombre" required">
       </div><div class="form-group">
         <label for="laboratorio_idlaboratorio">Laboratorio</label>
         <!-- <input type="text" class="form-control" id="laboratorio_idlaboratorio" name="laboratorio_idlaboratorio" required"> -->
         <select id="laboratorio_idlaboratorio" name="laboratorio_idlaboratorio" class="form-control select2-selection__rendered selectpicker" data-live-search="true"  required></select>                           
       </div><div class="form-group">
         <label for="unidad_idunidad">Unidad</label>
         <!-- <input type="text" class="form-control" id="unidad_idunidad" name="unidad_idunidad" required"> -->
         <select id="unidad_idunidad" name="unidad_idunidad" class="form-control selectpicker" data-live-search="true"  required></select> 
       </div><div class="form-group">
         <label for="tiempo_entrega_idtiempo_entrega">Tiempo de entrega</label>
         <!-- <input type="text" class="form-control" id="tiempo_entrega_idtiempo_entrega" name="tiempo_entrega_idtiempo_entrega" required"> -->
         <select id="tiempo_entrega_idtiempo_entrega" name="tiempo_entrega_idtiempo_entrega" class="form-control select2-search--inline selectpicker" data-live-search="true"  required></select> 
       </div><div class="form-group">
         <label for="precio_muestra_idprecio_muestra">Precio de la muestra</label>
         <!-- <input type="text" class="form-control" id="precio_muestra_idprecio_muestra" name="precio_muestra_idprecio_muestra" required"> -->
         <select id="precio_muestra_idprecio_muestra" name="precio_muestra_idprecio_muestra" class="form-control selectpicker" data-live-search="true"  required></select> 
       </div><div class="form-group">
         <label for="tipo_muestra_idtipo_muestra">Tipo de la muestra</label>
         <!-- <input type="text" class="form-control" id="tipo_muestra_idtipo_muestra" name="tipo_muestra_idtipo_muestra" required"> -->
         <select id="tipo_muestra_idtipo_muestra" name="tipo_muestra_idtipo_muestra" class="form-control selectpicker" data-live-search="true"  required></select> 
       </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/servicios.js"></script>

