   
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
if($_SESSION['Ensayos']==1)
{
?>
   <div class="main-content" id="listadoregistros">
       <!-- titulo del formulario -->
   <h2 >Abrasamieno de Suela <a id="btnagregar" onclick="mostrarform(true)" class="btn btn-primary"><i class="entypo-plus"></i>Agregar</a></h2>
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
        <form  name="formulario" id="formulario" method="POST">
                         
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Ciente(*):</label>
                            <input type="hidden" name="idalumno" id="idalumno">
                            <select id="representante_idrepresentante" name="representante_idrepresentante" class="form-control selectpicker" data-live-search="true"  required>
                            <option value="">--SELECCIONE--</option>
                            <option value="1">Clientes</option>
                            <option value="2">Empresa</option>
                            </select>
                          </div>

                         
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Nombre(*):</label>
                              <input type="text" class="form-control" name="nombre_alumno" id="nombre_alumno" minlength="10" maxlength="70" placeholder="INGRESE LOS APELLIDOS Y NOMBRES" required>
                          </div>


                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4>1. ANTECEDENTES(*):</h4> 
                              <textarea type="text" class="form-control" name="posicion_alumno" id="posicion_alumno" placeholder="Igrese la descripcion de los antecedentes" maxlength="500" ></textarea>
                          </div> 
                          
                            <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>2. IDENTIFICACION DE LASPROBETAS(*):</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>NOMBRE</th> 
                            <th>IDENTIFICACION DE PROBETAS</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td rowspan="4"> <textarea type="text" class="form-control"  required></textarea></td>  </tr> 
                            <tr> <td><input type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input type="text" class="form-control"  required></td> </tr> 
                             </tbody> 
                             </table> 
                          </div>

                          <h4>3. RESULTADOS(*):</h4> 
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                         
                          <label>Temperatura(*):</label>
                              <input type="text" class="form-control" name="posicion_alumno" id="posicion_alumno" required>
                          </div> 

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        
                          <label>Humedad relativa(*):</label>
                              <input type="text" class="form-control" name="posicion_alumno" id="posicion_alumno" required>
                          </div> 

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                          <label>Hoja técnica(*):</label>
                              <input type="text" class="form-control" name="posicion_alumno" id="posicion_alumno" required>
                          </div> 

                          <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>3.1 DATOS DE LAS PROBETAS ANTES DELENSAYO DE ABRASION:</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>IDENTIFICACION DE MATERIALES</th> 
                            <th>MUESTRA</th> 
                            <th>DIAMETRO INICIAL (mm)</th> 
                            <th>MASA INICIAL (mgr)</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input type="text" class="form-control"  required></td></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td> </tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input type="text" class="form-control"  required></td></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td> </tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input type="text" class="form-control"  required></td></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td> </tr> 
                             </tbody> 
                             </table> 
                          </div>

                          <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>3.2 DATOS DE LA PROBETA DESPUES DEL ENSAYO:</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>IDENTIFICACION DEL MATERIAL</th> 
                            <th>MUESTRA</th> 
                            <th>DIAMETRO INICIAL (mm3)</th> 
                            <th>DENSIDAD INDIVIDUAL (mgr/mm3)</th> 
                            <th>DENSIDAD PROMEDIO (mgr/mm3)</th> 
                            <th>DENSIDAD COMPUESTO DE REFERENCIA (mgr/mm3)</th> 
                            <th>MASA FINAL (mgr)</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td> <td><input type="text" class="form-control" required></td><td><input type="text" class="form-control"  required></td><td ><input type="text" class="form-control"  required></td><td rowspan="3"><input type="text" class="form-control"  required></td> <td rowspan="3"><input type="text" class="form-control"  required></td> <td ><input type="text" class="form-control"  required></td></tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td><td ><input type="text" class="form-control"  required></td> <td ><input type="text" class="form-control"  required></td></tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td><td ><input type="text" class="form-control"  required></td><td ><input type="text" class="form-control"  required></td> </tr> 

                             </tbody> 
                             </table> 
                          </div>

                          <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>3.3 DETERMINACION DE LA RESISTENCIA A LA ABRACION:</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>NOMBRE</th> 
                            <th>FORMULA UTILIZADA</th> 
                            <th>MUESTRA</th> 
                            <th>MUESTRAS INDIVIDUALES (perdida volumen relativo (mm3))</th> 
                            <th>MUESTRAS INDIVIDUALES (indice de la Res. a la abrasion (%))</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td rowspan="3">SUELA AKITA NITRILO-VERDE</td> <td rowspan="3"></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td></tr> 
                            <tr> <td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td><td><input type="text" class="form-control"  required></td> </tr> 

                             </tbody> 
                             </table> 
                          </div>

                          
                          


                       <!-- <div class="form-group">
                                    
                                     <div class="col-sm-2">
                                     <button class="form-control btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                                    
                                     </div>

                                     <div class="col-sm-2">
                                    
                                     <button class="form-control btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
                                     </div>
                       </div>
                         -->
                         
                        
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
<script type="text/javascript" src="scripts/abrasamiento_suela.js"></script>
<?php
}

ob_end_flush();

 ?>