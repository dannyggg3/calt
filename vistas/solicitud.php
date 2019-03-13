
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
if($_SESSION['Solicitudes']==1)
{
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >SOLICITUD <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th><th>Numero</th><th>Orden</th><th>fecha</th><th>tipo</th><th>observaciones</th><th>pago</th><th>fecha_estimada</th><th>usuario</th><th>cliente</th><th>total</th><th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
    <th>Opciones</th><th>Numero</th><th>Orden</th><th>fecha</th><th>tipo</th><th>observaciones</th><th>pago</th><th>fecha_estimada</th><th>usuario</th><th>cliente</th><th>total</th><th>Estado</th>
      
      </tfoot>
    </table>
    </div>
    </div>
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO SOLICITUD</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
    <input type="hidden" name="idsolicitud" id="idsolicitud">
  </div><div class="form-group">
         <label for="numero_solicitud" class="col-sm-3 control-label">NUMERO_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="numero_solicitud" name="numero_solicitud" required>
         </div>
        </div><div class="form-group">
         <label for="numero_orden_trabajo_solicitud" class="col-sm-3 control-label">NUMERO_ORDEN_TRABAJO_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="numero_orden_trabajo_solicitud" name="numero_orden_trabajo_solicitud" required>
         </div>
        </div><div class="form-group">
         <label for="fecha_solicitud" class="col-sm-3 control-label">FECHA_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="fecha_solicitud" name="fecha_solicitud" required>
         </div>
        </div><div class="form-group">
         <label for="tipo_cliente_solicitud" class="col-sm-3 control-label">TIPO_CLIENTE_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="tipo_cliente_solicitud" name="tipo_cliente_solicitud" required>
         </div>
        </div><div class="form-group">
         <label for="observaciones" class="col-sm-3 control-label">OBSERVACIONES</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="observaciones" name="observaciones" required>
         </div>
        </div><div class="form-group">
         <label for="forma_de_pago" class="col-sm-3 control-label">FORMA_DE_PAGO</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="forma_de_pago" name="forma_de_pago" required>
         </div>
        </div><div class="form-group">
         <label for="fecha_estimada_solicitud" class="col-sm-3 control-label">FECHA_ESTIMADA_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="fecha_estimada_solicitud" name="fecha_estimada_solicitud" required>
         </div>
        </div>
        <div class="form-group">
         <label for="cliente_idcliente" class="col-sm-3 control-label">CLIENTE</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="cliente_idcliente" name="cliente_idcliente" required"> -->
         <select name="cliente_idcliente" id="cliente_idcliente" class="form-control selectpicker" required></select>
         </div>
        </div><div class="form-group">
         <label for="total_solicitud" class="col-sm-3 control-label">TOTAL_SOLICITUD</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="total_solicitud" name="total_solicitud" required>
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
<script type="text/javascript" src="scripts/solicitud.js"></script>
<?php
}

ob_end_flush();

 ?>

