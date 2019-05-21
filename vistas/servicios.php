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
   <h2 >SERVICIOS <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th>
    <th>nombre</th
    ><th>laboratorio</th>
    <th>unidad</th>
    <th>tiempo_entrega</th
    ><th>precio_muestra</th>
    <th>tipo_muestra</th>
    <th>Metodos</th>
    <th>Requisitos</th>
    <th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th>
    <th>nombre</th
    ><th>laboratorio</th>
    <th>unidad</th>
    <th>tiempo_entrega</th
    ><th>precio_muestra</th>
    <th>tipo_muestra</th>
    <th>Metodos</th>
    <th>Requisitos</th>
    <th>Estado</th>
      </tfoot>
    </table>
    </div>
    </div>
    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO SERVICIOS</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
        <div class="form-group">
    <input type="hidden" name="idservicios" id="idservicios">
  </div><div class="form-group">
         <label  class="col-sm-3 control-label">NOMBRE</label>
         <div class="col-sm-5">
         <input type="text" class="form-control" id="nombre" name="nombre" required>
         </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">LABORATORIO</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="laboratorio_idlaboratorio" name="laboratorio_idlaboratorio" required"> -->
        <select name="laboratorio_idlaboratorio" id="laboratorio_idlaboratorio" class="form-control selectpicker" data-live-search="true" required></select>
        </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">UNIDAD</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="unidad_idunidad" name="unidad_idunidad" required"> -->
        <select name="unidad_idunidad" id="unidad_idunidad" class="form-control selectpicker" data-live-search="true" required></select>
         </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">TIEMPO_ENTREGA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="tiempo_entrega_idtiempo_entrega" name="tiempo_entrega_idtiempo_entrega" required"> -->
         <select name="tiempo_entrega_idtiempo_entrega" id="tiempo_entrega_idtiempo_entrega" class="form-control selectpicker" data-live-search="true" required></select>
        </div>
        </div><div class="form-group">
         <label class="col-sm-3 control-label">PRECIO_MUESTRA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="precio_muestra_idprecio_muestra" name="precio_muestra_idprecio_muestra" required"> -->
         <select name="precio_muestra_idprecio_muestra" id="precio_muestra_idprecio_muestra" class="form-control selectpicker" data-live-search="true" required></select>
       
        </div>
        </div><div class="form-group">
         <label class="col-sm-3 control-label">TIPO_MUESTRA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="tipo_muestra_idtipo_muestra" name="tipo_muestra_idtipo_muestra" required"> -->
         <select name="tipo_muestra_idtipo_muestra" id="tipo_muestra_idtipo_muestra" class="form-control selectpicker" data-live-search="true" required></select>
        </div>
        </div>      

        <div class="form-group">
         <label class="col-sm-3 control-label">Método de ensayo</label>
         <div class="col-sm-5">
         <a data-toggle="modal" href="#myModal" onclick="listarMetodo()">
         <button id="btnAgregarArt" class="form-control btn btn-info" type="button" ><i class="fa fa-save"></i>Agregar</button>
        </a>

        <table id="detallesMetodoEnsayo" class="table responsive"></table>
        
        </div>
        </div> 

        <div class="form-group">
         <label class="col-sm-3 control-label">Norma de requisitos</label>
         <div class="col-sm-5">
         <a data-toggle="modal" href="#myModalRequi" onclick="listarRequi()">
         <button id="btnAgregarRequi" class="form-control btn btn-info" type="button" ><i class="fa fa-save"></i>Agregar</button>
        </a>
        <table id="detallesRequicitos" class="table responsive"></table>
         
        </div>
        </div> 
         
         <div class="form-group">
         <label class="col-sm-3 control-label"></label>
         <div class="col-sm-5">
         <button class="form-control btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
         <br>
         <button class="form-control btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
        </div>
        </div>  
        </form>

        <!-- Modal -->
  <div class="modal fade" id="myModal" name="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione</h4>
        </div>
        <div class="modal-body table-responsive">
          <table id="metodoEnsayo" class="table responsive">
            <thead>
                <th>Opciones</th>
                <th>Título</th>
                <th>Descripción</th>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
              <th>Opciones</th>
              <th>Título</th>
              <th>Descripción</th>
            </tfoot>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        </div>        
      </div>
    </div>
  </div>  
  <!--Fin-Modal-->

      <!-- Modal -->
      <div class="modal fade" id="myModalRequi" name="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione</h4>
        </div>
        <div class="modal-body table-responsive">
          <table id="metodoRequici" class="table responsive">
            <thead>
                <th>Opciones</th>
                <th>Título</th>
                <th>Descripción</th>
            </thead>
            <tbody>
            </tbody>
            <tfoot>
              <th>Opciones</th>
              <th>Título</th>
              <th>Descripción</th>
            </tfoot>
          </table>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
        </div>        
      </div>
    </div>
  </div>  
  <!--Fin-Modal-->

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
<script type="text/javascript" src="scripts/servicios.js"></script>
<?php
}

ob_end_flush();

 ?>

