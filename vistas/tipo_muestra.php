
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">TIPO DE MUESTRA <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>TIPO</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>TIPO</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO DE TIPOS DE MUESTRAS</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group">
    <input type="hidden" name="idtipo_muestra" id="idtipo_muestra">
  </div><div class="form-group">
         <label for="tipo">TIPO</label>
         <input type="text" class="form-control" id="tipo" name="tipo" required">
       </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/tipo_muestra.js"></script>

