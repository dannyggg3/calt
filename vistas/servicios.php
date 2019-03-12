
<?php
require "header.php";
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >SERVICIOS <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
    <th>Opciones</th><th>nombre</th><th>laboratorio_idlaboratorio</th><th>unidad_idunidad</th><th>tiempo_entrega_idtiempo_entrega</th><th>precio_muestra_idprecio_muestra</th><th>tipo_muestra_idtipo_muestra</th><th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th><th>nombre</th><th>laboratorio_idlaboratorio</th><th>unidad_idunidad</th><th>tiempo_entrega_idtiempo_entrega</th><th>precio_muestra_idprecio_muestra</th><th>tipo_muestra_idtipo_muestra</th><th>Estado</th>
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
         <input type="text" class="form-control" id="nombre" name="nombre" required">
         </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">LABORATORIO_IDLABORATORIO</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="laboratorio_idlaboratorio" name="laboratorio_idlaboratorio" required"> -->
        <select name="laboratorio_idlaboratorio" id="laboratorio_idlaboratorio" class="form-control selectpicker" data-live-search="true"></select>
        </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">UNIDAD_IDUNIDAD</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="unidad_idunidad" name="unidad_idunidad" required"> -->
        <select name="unidad_idunidad" id="unidad_idunidad" class="form-control selectpicker" data-live-search="true"></select>
         </div>
        </div><div class="form-group">
         <label  class="col-sm-3 control-label">TIEMPO_ENTREGA_IDTIEMPO_ENTREGA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="tiempo_entrega_idtiempo_entrega" name="tiempo_entrega_idtiempo_entrega" required"> -->
         <select name="tiempo_entrega_idtiempo_entrega" id="tiempo_entrega_idtiempo_entrega" class="form-control selectpicker" data-live-search="true"></select>
        </div>
        </div><div class="form-group">
         <label class="col-sm-3 control-label">PRECIO_MUESTRA_IDPRECIO_MUESTRA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="precio_muestra_idprecio_muestra" name="precio_muestra_idprecio_muestra" required"> -->
         <select name="precio_muestra_idprecio_muestra" id="precio_muestra_idprecio_muestra" class="form-control selectpicker" data-live-search="true"></select>
       
        </div>
        </div><div class="form-group">
         <label class="col-sm-3 control-label">TIPO_MUESTRA_IDTIPO_MUESTRA</label>
         <div class="col-sm-5">
         <!-- <input type="text" class="form-control" id="tipo_muestra_idtipo_muestra" name="tipo_muestra_idtipo_muestra" required"> -->
         <select name="tipo_muestra_idtipo_muestra" id="tipo_muestra_idtipo_muestra" class="form-control selectpicker" data-live-search="true"></select>
        </div>
        </div>                
         <div class="form-group">     
           <div class="col-sm-2">
           <button class="form-control btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
           </div>
           <div class="col-sm-2">
           <button class="form-control btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
          <button type="button" onclick="guardaryeditar()"></button>
          </div>
         </div>         
        </form>
        </div>
      </div>
    </div>
    </div>


<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/servicios.js"></script>

