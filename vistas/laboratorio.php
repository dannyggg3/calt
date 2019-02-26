
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">Laboratorio <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>NOMBRE</th><th>CODIGO</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>NOMBRE</th><th>CODIGO</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO LABORATORIO</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group">
    <input type="hidden" name="idlaboratorio" id="idlaboratorio">
  </div><div class="form-group">
         <label for="nombre_laboratorio">NOMBRE</label>
         <input type="text" class="form-control" id="nombre_laboratorio" name="nombre_laboratorio" required">
       </div><div class="form-group">
         <label for="codigo_laboratorio">CODIGO</label>
         <input type="text" class="form-control" id="codigo_laboratorio" name="codigo_laboratorio" required">
       </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/laboratorio.js"></script>

