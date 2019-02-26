
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">TIEMPODE DE ENTREGA <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>TIEMPO</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>TIEMPO</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO TIEMPO DE ENTREGA</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group">
    <input type="hidden" name="idtiempo_entrega" id="idtiempo_entrega">
  </div><div class="form-group">
         <label for="tiempo">TIEMPO</label>
         <input type="text" class="form-control" id="tiempo" name="tiempo" required">
       </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/tiempo_entrega.js"></script>

