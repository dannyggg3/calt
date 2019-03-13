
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
if($_SESSION['Servicios']==1)
{
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >METODO_ENSAYO <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th><th>metodo</th><th>descripcion_ensayo</th><th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th><th>metodo</th><th>descripcion_ensayo</th><th>Estado</th>
      </tfoot>
    </table>
    </div>
    </div>
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO METODO_ENSAYO</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
    <input type="hidden" name="idmetodo_ensayo" id="idmetodo_ensayo">
  </div><div class="form-group">
         <label for="metodo" class="col-sm-3 control-label">METODO</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="metodo" name="metodo" required">
         </div>
        </div><div class="form-group">
         <label for="descripcion_ensayo" class="col-sm-3 control-label">DESCRIPCION_ENSAYO</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="descripcion_ensayo" name="descripcion_ensayo" required">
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
<script type="text/javascript" src="scripts/metodo_ensayo.js"></script>
<?php
}

ob_end_flush();

 ?>

