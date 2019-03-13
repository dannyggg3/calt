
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
   <h2 >EMPRESA <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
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
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO EMPRESA</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
    <input type="hidden" name="idempresa" id="idempresa">
  </div><div class="form-group">
         <label for="ruc_empresa" class="col-sm-3 control-label">RUC_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="ruc_empresa" name="ruc_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="codigo_empresa" class="col-sm-3 control-label">CODIGO_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="codigo_empresa" name="codigo_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="nombre_empresa" class="col-sm-3 control-label">NOMBRE_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="ciudad_empresa" class="col-sm-3 control-label">CIUDAD_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="ciudad_empresa" name="ciudad_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="direccion_empresa" class="col-sm-3 control-label">DIRECCION_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="direccion_empresa" name="direccion_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="telefono_empresa" class="col-sm-3 control-label">TELEFONO_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="telefono_empresa" name="telefono_empresa" required">
         </div>
        </div><div class="form-group">
         <label for="email_empresa" class="col-sm-3 control-label">EMAIL_EMPRESA</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="email_empresa" name="email_empresa" required">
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
<script type="text/javascript" src="scripts/empresa.js"></script>
<?php
}

ob_end_flush();

 ?>

