
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">empresa <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>ruc_empresa</th><th>codigo_empresa</th><th>nombre_empresa</th><th>ciudad_empresa</th><th>direccion_empresa</th><th>telefono_empresa</th><th>email_empresa</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>ruc_empresa</th><th>codigo_empresa</th><th>nombre_empresa</th><th>ciudad_empresa</th><th>direccion_empresa</th><th>telefono_empresa</th><th>email_empresa</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO empresa</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group  col-lg-3 col-md-3 col-sm-3 col-xs-12">
    <input type="hidden" name="idempresa" id="idempresa">
  </div><div class="form-group">
         <label for="ruc_empresa">ruc_empresa</label>
         <input type="text" class="form-control" id="ruc_empresa" name="ruc_empresa" required">
       </div><div class="form-group">
         <label for="codigo_empresa">codigo_empresa</label>
         <input type="text" class="form-control" id="codigo_empresa" name="codigo_empresa" required">
       </div><div class="form-group">
         <label for="nombre_empresa">nombre_empresa</label>
         <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" required">
       </div><div class="form-group">
         <label for="ciudad_empresa">ciudad_empresa</label>
         <input type="text" class="form-control" id="ciudad_empresa" name="ciudad_empresa" required">
       </div><div class="form-group">
         <label for="direccion_empresa">direccion_empresa</label>
         <input type="text" class="form-control" id="direccion_empresa" name="direccion_empresa" required">
       </div><div class="form-group">
         <label for="telefono_empresa">telefono_empresa</label>
         <input type="text" class="form-control" id="telefono_empresa" name="telefono_empresa" required">
       </div><div class="form-group">
         <label for="email_empresa">email_empresa</label>
         <input type="text" class="form-control" id="email_empresa" name="email_empresa" required">
       </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/empresa.js"></script>

