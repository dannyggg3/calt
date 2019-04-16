
<?php
    require_once "../modelos/Solicitud_empresa.php";
if (strlen(session_id()) < 1)
    session_start();
    
$solicitud=new Solicitud_empresa();

$idsolicitud_empresa=isset($_POST["idsolicitud_empresa"])? limpiarCadena($_POST["idsolicitud_empresa"]):"";

$numero_solicitud=isset($_POST["numero_solicitud"])? limpiarCadena($_POST["numero_solicitud"]):"";
$numero_orden_trabajo_solicitud=isset($_POST["numero_orden_trabajo_solicitud"])? limpiarCadena($_POST["numero_orden_trabajo_solicitud"]):"";
$fecha_solicitud=isset($_POST["fecha_solicitud"])? limpiarCadena($_POST["fecha_solicitud"]):"";
$tipo_cliente_solicitud=isset($_POST["tipo_cliente_solicitud"])? limpiarCadena($_POST["tipo_cliente_solicitud"]):"";
$observaciones=isset($_POST["observaciones"])? limpiarCadena($_POST["observaciones"]):"";
$observaciones_cliente=isset($_POST["observaciones_cliente"])? limpiarCadena($_POST["observaciones_cliente"]):"";
$forma_de_pago=isset($_POST["forma_de_pago"])? limpiarCadena($_POST["forma_de_pago"]):"";
$fecha_estimada_solicitud=isset($_POST["fecha_estimada_solicitud"])? limpiarCadena($_POST["fecha_estimada_solicitud"]):"";
$usuario_idusuario=$_SESSION['idusuario'];
$empresa_idempresa=isset($_POST["empresa_idempresa"])? limpiarCadena($_POST["empresa_idempresa"]):"";
$total_solicitud=isset($_POST["total"])? limpiarCadena($_POST["total"]):"";
$subtotal=isset($_POST["subtotal1"])? limpiarCadena($_POST["subtotal1"]):"";
$iva=isset($_POST["iva1"])? limpiarCadena($_POST["iva1"]):"";
$id_delegado=isset($_POST["id_delegado"])? limpiarCadena($_POST["id_delegado"]):"";



switch ($_GET["op"]){
    case 'guardaryeditar':

  
        $rspta=$solicitud->insertar($numero_solicitud,  $numero_orden_trabajo_solicitud,  
        $fecha_solicitud, $tipo_cliente_solicitud,  $observaciones, $observaciones_cliente,
        $forma_de_pago, $fecha_estimada_solicitud, $usuario_idusuario, 
        $empresa_idempresa,  $total_solicitud,
        $subtotal,$iva,$id_delegado,$_POST['servicios_idservicios'], 
        $_POST['descripcion_solicitud_ensayo'], $_POST['marca_solicitud_ensayo'], 
        $_POST['cantidad'], $_POST['precio'],$_POST['cantidad_muestra']);
         echo $rspta;
  
    
    case 'desactivar':
		$rspta=$solicitud->desactivar($idsolicitud_empresa);
 		 echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$solicitud->activar($idsolicitud_empresa);
 		 echo $rspta ? "1" : "0";
	break;

	  case 'mostrar':
		$rspta=$solicitud->mostrar($idsolicitud_empresa);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$solicitud->listar();
     $data= Array();
     $url='../reportes/solicitud_empresa.php?id=';
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>($reg->estado)?'<a class="btn btn-info btn-sm" onclick="mostrar('.$reg->idsolicitud_empresa.')"><i class="entypo-eye"></i></a>'.
         ' <a class="btn btn-danger btn-sm" onclick="desactivar('.$reg->idsolicitud_empresa.')"><i class="entypo-cancel"></i></a>'.
         ' <a target="_blank" href="'.$url.$reg->idsolicitud_empresa.'" class="btn btn-primary btn-sm" ><i class="entypo-export"></i></a>':
         '<a class="btn btn-info btn-sm" onclick="mostrar('.$reg->idsolicitud_empresa.')"><i class="entypo-eye"></i></a>'.
         ' <a class="btn btn-green btn-sm" onclick="activar('.$reg->idsolicitud_empresa.')"><i class="entypo-check"></i></a>'.
         ' <a target="_blank" href="'.$url.$reg->idsolicitud_empresa.'" class="btn btn-primary btn-sm"><i class="entypo-export"></i></a>',
         "1"=>$reg->numero_solicitud,
         "2"=>$reg->numero_orden_trabajo_solicitud,
         "3"=>$reg->fecha_solicitud,
         "4"=>$reg->tipo_cliente_solicitud,
         "5"=>$reg->observaciones,
         "6"=>$reg->forma_de_pago,
         "7"=>$reg->fecha_estimada_solicitud,
         "8"=>$reg->usuario_idusuario,
         "9"=>$reg->empresa_idempresa,
         "10"=>$reg->total_solicitud,
         "11"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;


    case 'listarEnsayo':

   require_once "../modelos/Servicios.php";
   $servicios=new Servicios();  
   $rspta=$servicios->listar();

		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>'<a class="btn btn-green btn-sm" onclick="agregarEnsayo('.$reg->idservicios.',\''.$reg->nombre.'\',\''.$reg->precio.'\')"><i class="entypo-check"></i></a>',
         "1"=>$reg->nombre_laboratorio,
         "2"=>$reg->nombre,
         "3"=>$reg->precio,
         "4"=>$reg->nombre_unidad,
         "5"=>$reg->tiempo
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;

    case 'listarDetalle':
    
    $id=$_GET['id'];
    $rspta=$solicitud->listarDetalles($id);
    $regTotales=$rspta->fetch_object();

    $td=' 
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
                    <td><h4 id="subtotal_compra" style="text-align: right" >$/. '.$regTotales->subtotal.'/</h4><input type="hidden" name="subtotal1" id="subtotal1"></td>
                    </tr>

                     <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>IVA 12%</td>
                    <td><h4 id="iva_compra" style="text-align: right" >$/. '.$regTotales->iva.'/</h4><input type="hidden" name="iva1" id="iva1"></td>
                    </tr>

                    <tr>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th></th>
                      <th>TOTAL</th>
                      <th><h4 id="total_compra" style="text-align: right">$/. '.$regTotales->total_solicitud.'/</h4><input type="hidden" name="total" id="total"> </th>
                    </tr>
                   
          </tfoot>

          <tbody>

  ';

    $rspta=$solicitud->listarDetalles($id);
    $cont=0;

    while ($reg=$rspta->fetch_object()){

      $subtotal = $reg->cantidad * $reg->precio;
      
      $td.='<tr class="filas" id="fila' . $cont . '">'.
      '<td> <button type="button" class="btn btn-danger" >X</button> </td>'.
            '<td> <input type="hidden" name="servicios_idservicios[]" id="servicios_idservicios[]" value="' . $reg->servicios_idservicios . '" >' . $reg->nombre . '</td>'.
            '<td> <input type="text" name="descripcion_solicitud_ensayo[]" id="descripcion_solicitud_ensayo[]"  value="'.$reg->descripcion_solicitud_ensayo.'" ></td>'.
            '<td> <input type="text" name="marca_solicitud_ensayo[]" id="marca_solicitud_ensayo[]"  value="'.$reg->marca_solicitud_ensayo.'" ></td>'. 
            '<td> <input type="number" name="cantidad_muestra[]" id="cantidad_muestra[]" value="'.$reg->cantidad_muestra.'" > </td>'.
            '<td> <input type="number" name="cantidad[]" id="cantidad[]" onchange="modificarSubtotales()"  value="'.$reg->cantidad.'" > </td>'.
            '<td> <input type="number" name="precio[]" id="precio[]" onchange="modificarSubtotales()" value="'.$reg->precio.'"> </td>'.
            '<td> <span name="subtotal" id="subtotal' . $cont . '">' . $subtotal . '</span> </td>'.
            '<td> <a  onclick="modificarSubtotales()" class="btn btn-info btn-sm "><i class="entypo-arrows-ccw"></i></a></td>'.
            '</tr>';
            $cont++;
    }
    $td.=' </tbody>';

    echo $td;

    break;
    
    case 'mostrarsolicitud':
     $rspta=$solicitud->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idsolicitud_empresa.'">'.$reg->numero_solicitud.'</option>';

             }
  break;
  

  case 'mostrarDelegado':
  $rspta=$solicitud->selectDelegado();
  echo '<option value="" > -- SELECCIONE --- </option>';
  while ($reg = $rspta->fetch_object())
          {
            echo '<option value="'.$reg->idusuario.'">'.$reg->nombre_usuario.'</option>';

          }
  break;

}
    
?>
    