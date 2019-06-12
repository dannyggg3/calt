   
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
        <th>Tipo</th>
        <th>Fecha</th>
        <th>Num-Solicitud</th>
        <th>Cod-Cliente</th>
        <th>Nom-Cliente</th>
      </thead>
      <tbody>                            
      </tbody>
      <tfoot>
      <th>Opciones</th>
        <th>Tipo</th>
        <th>Fecha</th>
        <th>Num-Solicitud</th>
        <th>Cod-Cliente</th>
        <th>Nom-Cliente</th>
      </tfoot>
    </table>
 
  
    
    </div>
    </div>

<!-- FINALIZA LA TABLAS Y SE MUESTRA EL FORMULARIO PARA LLENAR LOS DATOS -->

    <div class="main-content" id="formularioregistros">

    <h2>ABRASAMIENTO DE SUELA</h2>

    <div class="col-md-12">
      <div class="panel panel-primary">
        <div class="panel-body">
        <form  name="formulario" id="formulario" method="POST">
                         
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Tipo(*):</label>
                            <input type="hidden" name="idtipo_ensayo_solicitd" id="idtipo_ensayo_solicitd">
                            <select id="tipo_cliente" name="tipo_cliente" class="form-control selectpicker" data-live-search="true"  required>
                            <option value="">--SELECCIONE--</option>
                            <option value="Clientes">Clientes</option>
                            <option value="Empresa">Empresa</option>
                            </select>
                          </div>

                         
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                            <label>Cliente(*):</label>
                            <select id="id_cliente" name="id_cliente" class="form-control selectpicker" data-live-search="true"  required></select>
                          </div>


                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4>1. ANTECEDENTES:</h4> 
                              <textarea id="v0" name="v0" type="text" class="form-control"  placeholder="Igrese la descripcion de los antecedentes" maxlength="500" ></textarea>
                          </div> 
                          
                            <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>2. IDENTIFICACION DE LASPROBETAS:</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>NOMBRE</th> 
                            <th>IDENTIFICACION DE PROBETAS</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td rowspan="4"> SUELA POLIURETANO INYECTADO DOBLE DENSIDAD</td>  </tr> 
                            <tr> <td><input id="v1" name="v1" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input id="v2" name="v2" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input id="v3" name="v3" type="text" class="form-control"  required></td> </tr> 
                             </tbody> 
                             </table> 
                          </div>

                          <h4>3. RESULTADOS:</h4> 
                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                         
                          <label>Temperatura(*):</label>
                              <input id="v4" name="v4" type="text" class="form-control"  required>
                          </div> 

                          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        
                          <label>Humedad relativa(*):</label>
                              <input id="v5" name="v5" type="text" class="form-control"  required>
                          </div> 

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <label>Hoja técnica(*):</label>
                              <input id="v6" name="v6" type="text" class="form-control"  required>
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
                            <th>MASA AGUA + PROBETA</th> 
                            <th>MASA + AGUA</th> 
                            <th>VARIABLE</th> 
                            <th>MASA FINAL</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input id="v7" name="v7" type="text" class="form-control"  required></td></td><td><input id="v8" name="v8" type="text" class="form-control"  required></td><td><input id="v9" name="v9" type="text" class="form-control"  required></td><td><input id="maPro1" name="maPro1" type="text" class="form-control"  required></td><td><input id="maAga1" name="maAga1" type="text" class="form-control"  required></td><td><input id="variabl1" name="variabl1" type="text" class="form-control"  required></td><td><input id="mafinal1" name="mafinal1" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input id="v10" name="v10" type="text" class="form-control"  required></td></td><td><input id="v11" name="v11" type="text" class="form-control"  required></td><td><input id="v12" name="v12" type="text" class="form-control"  required></td> <td><input id="maPro2" name="maPro2" type="text" class="form-control"  required></td><td><input id="maAga2" name="maAga2" type="text" class="form-control"  required></td><td><input id="variabl2" name="variabl2" type="text" class="form-control"  required></td><td><input id="mafinal2" name="mafinal2" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input id="v13" name="v13" type="text" class="form-control"  required></td></td><td><input id="v14" name="v14" type="text" class="form-control"  required></td><td><input id="v15" name="v15" type="text" class="form-control"  required></td> <td><input id="maPro3" name="maPro4" type="text" class="form-control"  required></td><td><input id="maAga3" name="maAga3" type="text" class="form-control"  required></td><td><input id="variabl3" name="variabl3" type="text" class="form-control"  required></td><td><input id="mafinal3" name="mafinal3" type="text" class="form-control"  required></td> </tr> 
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
                            <tr> <td>Suela puliuretano inyectado doble densidad</td> <td><input id="v16" name="v16" type="text" class="form-control" required></td><td><input id="v17" name="v17" type="text" class="form-control"  required></td><td ><input id="v18" name="v18" type="text" class="form-control"  required></td><td rowspan="3"><input id="v19" name="v19" type="text" class="form-control"  required></td> <td rowspan="3"><input id="v20" name="v20" type="text" class="form-control"  required></td> <td ><input id="v21" name="v21" type="text" class="form-control"  required></td></tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input id="v22" name="v22" type="text" class="form-control"  required></td><td><input id="v23" name="v23" type="text" class="form-control"  required></td><td ><input id="v24" name="v24" type="text" class="form-control"  required></td> <td ><input id="v25" name="v25" type="text" class="form-control"  required></td></tr> 
                            <tr> <td>Suela puliuretano inyectado doble densidad</td><td><input id="v26" name="v26" type="text" class="form-control"  required></td><td><input id="v27" name="v27" type="text" class="form-control"  required></td><td ><input id="v28" name="v28" type="text" class="form-control"  required></td><td ><input id="v29" name="v29" type="text" class="form-control"  required></td> </tr> 

                             </tbody> 
                             </table> 
                          </div>

                          <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>3.3 DETERMINACION DE LA RESISTENCIA A LA ABRACION: <button type="button" class="btn btn-primary" onclick="calResisAbra()">CALCULAR</button> </h4> 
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
                            <tr> <td rowspan="3">SUELA NITRILO CON NATRAL / CAFE VERDE - AKITA</td> <td rowspan="3"></td><td><input id="v30" name="v30" type="text" class="form-control"  required></td><td><input id="v31" name="v31" type="text" class="form-control"  required></td><td><input id="v32" name="v32" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td><input id="v33" name="v33" type="text" class="form-control"  required></td><td><input id="v34" name="v34" type="text" class="form-control"  required></td><td><input id="v35" name="v35" type="text" class="form-control"  required></td></tr> 
                            <tr> <td><input id="v36" name="v36" type="text" class="form-control"  required></td><td><input id="v37" name="v37" type="text" class="form-control"  required></td><td><input id="v38" name="v38" type="text" class="form-control"  required></td> </tr> 
                            <tr> <td colspan="3">MEDIA ARITMÉTICA O VALOR MEDIO</td><td><input id="v39" name="v39" type="text" class="form-control"  required></td><td><input id="v40" name="v40" type="text" class="form-control"  required></td> </tr> 
                             </tbody> 
                             </table> 
                          </div>

                          <div  class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            <h4>4. ANALISIS DE RESLTADOS:</h4> 
                            <table class="table table-bordered"> 
                            <thead> 
                            <tr> 
                            <th>NOMBRE</th> 
                            <th>IDENTIFICACION</th> 
                            <th>RESISTENCIOA A LA ABRACION (MM3)</th> 
                            <th>REQICITO (mm3)</th> 
                            </tr> 
                            </thead> 
                            <tbody> 
                            <tr> 
                            <td>SUELA POLIURETANO INYECTADO DOBLE DENSIDAD</td>
                            <td><input id="v41" name="v41" type="text" class="form-control"  required></td>
                            <td><input id="v42" name="v42" type="text" class="form-control"  required></td>
                            <td><input id="v43" name="v43" type="text" class="form-control"  required></td>
                            </tr> 
                             </tbody> 
                             </table> 
                          </div>

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4>DESCRIPCION:</h4> 
                          <textarea id="v44" name="v44" type="text" class="form-control"  placeholder="Igrese la descripcion del análisis de resltados" maxlength="500" ></textarea>                          
                          </div> 

                          <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                          <h4>5. CONCLUSIONES:</h4> 
                          <textarea id="v45" name="v45" type="text" class="form-control"  placeholder="Igrese la descripcion de la conculsion" maxlength="500" ></textarea>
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
<script type="text/javascript" src="scripts/abrasamiento_suela.js"></script>
<?php
}

ob_end_flush();

 ?>