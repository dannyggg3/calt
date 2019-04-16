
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
   <h2 >SOLICITUD EMPRESA <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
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
        <form  name="formulario" id="formulario" method="POST">
        <div class="form-group">
         <input type="hidden" name="idsolicitud_empresa" id="idsolicitud_empresa">
         </div>
         
      
        <div class="row">
						
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="numero_solicitud">Número de solicitud</label>
							  <input type="text" class="form-control" id="numero_solicitud" name="numero_solicitud" required>
							</div>
            </div>
            
            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="numero_orden_trabajo_solicitud">Orden de trabajo</label>
                <input type="text" class="form-control" id="numero_orden_trabajo_solicitud" name="numero_orden_trabajo_solicitud" required>
							</div>
            </div>
            
            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="fecha_solicitud">Fecha</label>
                <input type="date" class="form-control " id="fecha_solicitud" name="fecha_solicitud" required>
							</div>
            </div>
            
            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="tipo_cliente_solicitud">Tipo de cliente</label>
                <!-- <input type="text" class="form-control " id="tipo_cliente_solicitud" name="tipo_cliente_solicitud" required> -->
                <select class="form-control" name="tipo_cliente_solicitud" id="tipo_cliente_solicitud" required>
               <option value="Interno">Interno</option>
               <option value="Externo">Externo</option>
                </select>
              </div>
						</div>
						
          </div>
          

        <div class="row">
						
						<div class="col-md-9">
							<div class="form-group">
								<label class="control-label" for="observaciones">Observaciones</label>
                <input type="text" class="form-control" id="observaciones" name="observaciones" required>
							</div>
            </div>
            
            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="forma_de_pago">Forma de pago</label>
                <!-- <input type="text" class="form-control" id="forma_de_pago" name="forma_de_pago" required> -->
                <select class="form-control" name="forma_de_pago" id="forma_de_pago" required>
               <option value="Contado">Contado</option>
               <option value="30 Días">30 Días</option>
               <option value="60 Días">60 Días</option>
                </select>
							</div>
            </div>
            
            
          </div>

          <div class="row">
						
						<div class="col-md-12">
							<div class="form-group">
								<label class="control-label" for="observaciones_cliente">Observaciones de acuerdo del cliente</label>
                <input type="text" class="form-control" id="observaciones_cliente" name="observaciones_cliente" required>
							</div>
            </div>
               
          </div>
          
          <div class="row">
						
						<div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="fecha_estimada_solicitud">Fecha estimada</label>
                <input type="date" class="form-control " id="fecha_estimada_solicitud" name="fecha_estimada_solicitud" required>
							</div>
            </div>
            
            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="empresa_idempresa">Cliente</label>
                <select name="empresa_idempresa" id="empresa_idempresa" class="form-control selectpicker" data-live-search="true" required></select>
							</div>
            </div>

            <div class="col-md-3">
							<div class="form-group">
								<label class="control-label" for="id_delegado">Delegado</label>
                <select name="id_delegado" id="id_delegado" class="form-control selectpicker" data-live-search="true" required></select>
							</div>
            </div>

            <div class="col-md-3">
							<div class="form-group">
              <label class="control-label" for="btnAgrear"></label>
                <button type="button" data-toggle="modal" href="#myModal" class="form-control btn btn-green btn-block" id="btnAgrearServicio" onclick="listarservicios()">Agregar Servicios</button>
							</div>
            </div>
            
          </div>
          
          <div class="row">
          <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
                  
                  <table id="detalles" class="table table-striped table-bordered table-condensed table-hover">
                   
                   
                    <thead style="background-color: #A9D0F5">
                      <th>Opciones</th>
                      <th>Ensayo</th>
                      <th>Descripción</th>
                      <th>Marca</th>
                      <th>Muestras</th>
                      <th>Cantidad</th>
                      <th>Costo</th>
                      <th>Subtotal</th>
                    </thead>

                    

                    <tfoot>
                    <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>SUBTOTAL</td>
                    <td><h4 id="subtotal_compra" style="text-align: right">$/. 0.00/</h4><input type="hidden" name="subtotal1" id="subtotal1"></td>
                    </tr>

                     <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>IVA 12%</td>
                    <td><h4 id="iva_compra" style="text-align: right">$/. 0.00/</h4><input type="hidden" name="iva1" id="iva1"></td>
                    </tr>

                    <tr>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th>TOTAL</th>
                      <th><h4 id="total_compra" style="text-align: right">$/. 0.00/</h4> <input type="hidden" name="total" id="total"></th>
                    </tr>
                   
                    </tfoot>
                    <tbody>
                
                    </tbody>

                  </table>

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

    <!-- Modal -->
  <div class="modal fade" id="myModal" name="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione un servicio</h4>
        </div>
        <div class="modal-body">
          <table id="tblservicios" class="table table-striped table-bordered table-condensed table-hover">
            <thead>
                <th>Opciones</th>
                <th>Laboratorio</th>
                <th>Nombre</th>
                <th>Costo</th>
                <th>Unidad</th>
                <th>Tiempo</th>
            </thead>
            <tbody>
              
            </tbody>
            <tfoot>
            <th>Opciones</th>
                <th>Laboratorio</th>
                <th>Nombre</th>
                <th>Costo</th>
                <th>Unidad</th>
                <th>Tiempo</th>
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


   

<?php
}
else
{
  require 'noacceso.php';
}
require 'footer.php';
?>
<script type="text/javascript" src="scripts/solicitud_empresa.js"></script>
<?php
}

ob_end_flush();

 ?>

