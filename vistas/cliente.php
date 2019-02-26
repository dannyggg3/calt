   
<?php
require 'header.php';
?>
   <div class="box box-block bg-white" id="listadoregistros">
<!-- titulo del formulario -->
   <h5 class="m-b-1 primary">Clientes <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
    <div class="table-responsive" >
    <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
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

    <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO CLIENTE</h5>

    <form name="formulario" id="formulario" method="POST">
                         
    <div class="row ">

        <!-- EMPIEZA LA CAJA DE TEXTO -->
         <div class="form-group  col-lg-3 col-md-3 col-sm-3 col-xs-12">
            <label>Cédula(*):</label>
            <input type="hidden" name="idcliente" id="idcliente">
            <input type="text" class="form-control" name="cedula_cliente" id="cedula_cliente"  required>
          </div>
          <!-- FIN DE LA CAJA DE TEXTO -->
                    
         <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
           <label>Código(*):</label>
             <input class="form-control" type="text" name="codigo_cliente" id="codigo_cliente"> 
         </div>

         <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <label>Nombre(*):</label>
              <input class="form-control" type="text" name="nombre_cliente" id="nombre_cliente"> 
        </div>
    </div>
    <div class="row ">
         <div class="form-group  col-lg-3 col-md-3 col-sm-3 col-xs-12">
            <label>Ciudad(*):</label>
            <input type="text" class="form-control" name="ciudad_cliente" id="ciudad_cliente" required>
          </div>
                    
         <div class="form-group col-lg-9 col-md-9 col-sm-9 col-xs-12">
           <label>Dirección(*):</label>
             <input class="form-control" type="text" name="direccion_cliente" id="direccion_cliente"> 
         </div>

    </div>

    <div class="row ">
         <div class="form-group  col-lg-3 col-md-3 col-sm-3 col-xs-12">
            <label>Cargo(*):</label>
            <input type="text" class="form-control" name="cargo_cliente" id="cargo_cliente"  required>
          </div>

          <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
           <label>Teléfono(*):</label>
             <input class="form-control" type="text" name="telefono_cliente" id="telefono_cliente"> 
         </div>
                    
         <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
           <label>Email(*):</label>
             <input class="form-control" type="text" name="email_cliente" id="email_cliente"> 
         </div>

    </div>
<!-- BOTONES DE UARDAR Y CANCELAR -->

    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require 'footer.php';
?>
<script type="text/javascript" src="scripts/cliente.js"></script>