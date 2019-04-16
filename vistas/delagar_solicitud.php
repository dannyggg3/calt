   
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
if($_SESSION['Clientes']==1)
{
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >DELAGAR SOLICITUD </h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th>
    <th>Solicitud</th>
    <th>Orden de trabajo</th>
    <th>Fecha</th>
    <th>Cliente</th>
    <th>Delegado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th>
    <th>Solicitud</th>
    <th>Orden de trabajo</th>
    <th>Fecha</th>
    <th>Cliente</th>
    <th>Delegado</th>
      </tfoot>
    </table>
    </div>
    </div>
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO DELAGAR_SOLICITUD</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
         <input type="hidden" name="iddelagar_solicitud" id="iddelagar_solicitud">
        </div>
        
        <div class="form-group">
         <label for="usuario_idusuario" class="col-sm-3 control-label">USUARIO DELEGADO</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="usuario_idusuario" name="usuario_idusuario" required> -->
         <select name="usuario_idusuario" id="usuario_idusuario" class="form-control selectpicker" data-live-search="true" required></select>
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
<script type="text/javascript" src="scripts/delagar_solicitud.js"></script>
<?php
}

ob_end_flush();

 ?>
