<?php
ob_start();
session_start();
if(!isset($_SESSION['nombre']))
{
  header("Location:login.html");
}
else
{
  
require 'header.php';
if($_SESSION['Configuracion']==1)
{
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >USUARIO <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th>
    <th>Cédula</th>
    <th>Nombre</th>
    <th>Dirección</th>
    <th>Teléfono</th>
    <th>Celular</th>
    <th>Email</th>
    <th>Cargo</th>
    <th>Login</th>
    <th>Imagen</th>
    <th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th>
    <th>Cédula</th>
    <th>Nombre</th>
    <th>Dirección</th>
    <th>Teléfono</th>
    <th>Celular</th>
    <th>Email</th>
    <th>Cargo</th>
    <th>Login</th>
    <th>Imagen</th>
    <th>Estado</th>  
      </tfoot>
    </table>
    </div>
    </div>
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO USUARIO</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
    <input type="hidden" name="idusuario" id="idusuario">
  </div><div class="form-group">
         <label for="nombre_usuario" class="col-sm-3 control-label">NOMBRE(*)</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" required>
         </div>
        </div><div class="form-group">
         <label for="cedula_usuario" class="col-sm-3 control-label">CEDULA(*)</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="cedula_usuario" name="cedula_usuario" required>
         </div>
        </div><div class="form-group">
         <label for="telefono_usuario" class="col-sm-3 control-label">TELEFONO(*)</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="telefono_usuario" name="telefono_usuario" required>
         </div>
        </div>
        <div class="form-group">
         <label for="direccion_usuario" class="col-sm-3 control-label">DIRECCION(*)</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="direccion_usuario" name="direccion_usuario" required>
         </div>
        </div>

        <div class="form-group">
         <label for="celular_usuario" class="col-sm-3 control-label">CELULAR</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="celular_usuario" name="celular_usuario" required>
         </div>
        </div>
        
        <div class="form-group">
         <label for="email_usuario" class="col-sm-3 control-label">EMAIL(*)</label>
         <div class="col-sm-5">
         <input type="email" class="form-control" id="email_usuario" name="email_usuario" required>
         </div>
        </div><div class="form-group">
         <label for="cargo_usuario" class="col-sm-3 control-label">Cargo(*)</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="tipo_usuario" name="tipo_usuario" required> -->
         <select name="cargo_usuario" id="cargo_usuario" class="form-control selectpicker">
         <option value="">--SELECCIONE--</option>         
         <option value="Administrador">Administrador</option>
         <option value="Secretaria">Secretaria</option>
         </select>
         </div>
        </div>

        <div class="form-group">
         <label for="login_usuario" class="col-sm-3 control-label">LOGIN(*)</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="login_usuario" name="login_usuario" required>
         </div>
        </div>
        
        <div class="form-group">
         <label for="clave_usuario" class="col-sm-3 control-label">CLAVE(*)</label>
         <div class="col-sm-5">
         <input type="password" class="form-control" id="clave_usuario" name="clave_usuario" required>
         </div>
        </div>
        
        <div class="form-group">
        <label for="imagen" class="col-sm-3 control-label">Imagen</label>
        <div class="col-sm-5">
        <input type="file" class="form-control" name="imagen" id="imagen">
        <input type="hidden" name="imagenactual" id="imagenactual">
        <img src="" width="150px" height="120px" id="imagenmuestra">
        </div>
        </div> 
        
        <div class="form-group">
        <label for="permisos" class="col-sm-3 control-label">Permisos</label>
        <div class="col-sm-5">
         <ul style="list-style: none;" id="permisos" name="permisos">                      
        </ul>
        </div>
        </div>
        
         <div class="form-group">     
           <div class="col-sm-2">
           <button class="form-control btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
           </div>
           <div class="col-sm-2">
           <button class="form-control btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
           </div>
         </div>         
        </form>
        </div>
      </div>
    </div>
    </div>


<?php
}
else
{
  require 'noacceso.php';
}
require 'footer.php';
?>
<script type="text/javascript" src="scripts/usuario.js"></script>
<?php
}

ob_end_flush();

 ?>

