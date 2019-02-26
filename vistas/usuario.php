
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">usuario <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  <th>Opciones</th><th>NOMBRE</th><th>CEDULA</th><th>TELEFONO</th><th>CIUDAD</th><th>DIRECCION</th><th>EMAIL</th><th>TIPO</th><th>IMAGEN</th><th>Estado</th>
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  <th>Opciones</th><th>NOMBRE</th><th>CEDULA</th><th>TELEFONO</th><th>CIUDAD</th><th>DIRECCION</th><th>EMAIL</th><th>TIPO</th><th>IMAGEN</th><th>Estado</th>
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO DE USUARIOS</h5>

    <form name="formulario" id="formulario" method="POST">
    <div class="form-group">
    <input type="hidden" name="idusuario" id="idusuario">
  </div><div class="form-group">
         <label for="nombre_usuario">NOMBRE</label>
         <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" required">
       </div><div class="form-group">
         <label for="cedula_usuario">CEDULA</label>
         <input type="text" class="form-control" id="cedula_usuario" name="cedula_usuario" required">
       </div><div class="form-group">
         <label for="telefono_usuario">TELEFONO</label>
         <input type="text" class="form-control" id="telefono_usuario" name="telefono_usuario" required">
       </div><div class="form-group">
         <label for="ciudad_usuario">CIUDAD</label>
         <input type="text" class="form-control" id="ciudad_usuario" name="ciudad_usuario" required">
       </div><div class="form-group">
         <label for="direccion_usuario">DIRECCION</label>
         <input type="text" class="form-control" id="direccion_usuario" name="direccion_usuario" required">
       </div><div class="form-group">
         <label for="email_usuario">EMAIL</label>
         <input type="text" class="form-control" id="email_usuario" name="email_usuario" required">
       </div><div class="form-group">
         <label for="tipo_usuario">TIPO USUARIO</label>
         <input type="text" class="form-control" id="tipo_usuario" name="tipo_usuario" required">
       </div><div class="form-group">
         <label for="clave_usuario">CLAVE</label>
         <input type="password" class="form-control" id="clave_usuario" name="clave_usuario" required">
       </div><div class="form-group">
        <input type="file" class="form-control" name="imagen" id="imagen">
        <input type="hidden" name="imagenactual" id="imagenactual">
        <img src="" width="150px" height="120px" id="imagenmuestra">
        </div>
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/usuario.js"></script>

