   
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
   <h2 >Clientes <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
    <div class="table-responsive" >
    <table id="tbllistado" class="table responsive">
    <thead>
      <!-- titulos de las tablas -->
      <th>Opciones</th>
        <th>Cédula</th>
        <th>Codigo</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Ciudad</th>
        <th>Dirección</th>
        <th>Cargo</th>
        <th>Email</th>
        <th>Estado</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th>
        <th>Cédula</th>
        <th>Codigo</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Ciudad</th>
        <th>Dirección</th>
        <th>Cargo</th>
        <th>Email</th>
        <th>Estado</th>
      </tfoot>
    </table>

  
    
    </div>
    </div>

<!-- FINALIZA LA TABLAS Y SE MUESTRA EL FORMULARIO PARA LLENAR LOS DATOS -->

    <div class="main-content" id="formularioregistros">

    <h2>FORMULARIO CLIENTE</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form class="form-horizontal form-groups-bordered" name="formulario" id="formulario" method="POST">
                         
                         <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Cédula(*)</label>
                                     <div class="col-sm-5">
                                       <input type="hidden" name="idcliente" id="idcliente">
                                       <input type="text" class="form-control" name="cedula_cliente" id="cedula_cliente"  required>
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Código(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input class="form-control" type="text" name="codigo_cliente" id="codigo_cliente"> 
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Nombre(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input class="form-control" type="text" name="nombre_cliente" id="nombre_cliente"> 
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Ciudad(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input type="text" class="form-control" name="ciudad_cliente" id="ciudad_cliente" required>
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Dirección(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input class="form-control" type="text" name="direccion_cliente" id="direccion_cliente"> 
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Cargo(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input type="text" class="form-control" name="cargo_cliente" id="cargo_cliente"  required>
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Teléfono(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input class="form-control" type="text" name="telefono_cliente" id="telefono_cliente"> 
                                     </div>
                       </div>
                       
                       <div class="form-group">
                                     <label for="field-1" class="col-sm-3 control-label">Email(*)</label>
                                     
                                     <div class="col-sm-5">
                                     <input class="form-control" type="text" name="email_cliente" id="email_cliente"> 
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
                        
                         
                        
                     <!-- BOTONES DE UARDAR Y CANCELAR -->
                     
                        
                     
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
<script type="text/javascript" src="scripts/cliente.js"></script>
<?php
}

ob_end_flush();

 ?>