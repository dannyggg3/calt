
<?php
    require_once "../modelos/Solicitud.php";
if (strlen(session_id()) < 1)
    session_start();
    
$solicitud=new Solicitud();

$idsolicitud=isset($_POST["idsolicitud"])? limpiarCadena($_POST["idsolicitud"]):"";
$numero_solicitud=isset($_POST["numero_solicitud"])? limpiarCadena($_POST["numero_solicitud"]):"";
$numero_orden_trabajo_solicitud=isset($_POST["numero_orden_trabajo_solicitud"])? limpiarCadena($_POST["numero_orden_trabajo_solicitud"]):"";
$fecha_solicitud=isset($_POST["fecha_solicitud"])? limpiarCadena($_POST["fecha_solicitud"]):"";
$tipo_cliente_solicitud=isset($_POST["tipo_cliente_solicitud"])? limpiarCadena($_POST["tipo_cliente_solicitud"]):"";
$observaciones=isset($_POST["observaciones"])? limpiarCadena($_POST["observaciones"]):"";
$forma_de_pago=isset($_POST["forma_de_pago"])? limpiarCadena($_POST["forma_de_pago"]):"";
$fecha_estimada_solicitud=isset($_POST["fecha_estimada_solicitud"])? limpiarCadena($_POST["fecha_estimada_solicitud"]):"";
$usuario_idusuario=$_SESSION['idusuario'];
$cliente_idcliente=isset($_POST["cliente_idcliente"])? limpiarCadena($_POST["cliente_idcliente"]):"";
$total_solicitud=isset($_POST["total_solicitud"])? limpiarCadena($_POST["total_solicitud"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idsolicitud)){
        $rspta=$solicitud->insertar($numero_solicitud,$numero_orden_trabajo_solicitud,$fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,$total_solicitud);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$solicitud->editar($idsolicitud,$numero_solicitud,$numero_orden_trabajo_solicitud,$fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,$total_solicitud);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$solicitud->desactivar($idsolicitud);
 		 echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$solicitud->activar($idsolicitud);
 		 echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$solicitud->mostrar($idsolicitud);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$solicitud->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idsolicitud.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idsolicitud.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idsolicitud.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idsolicitud.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->numero_solicitud,"2"=>$reg->numero_orden_trabajo_solicitud,"3"=>$reg->fecha_solicitud,"4"=>$reg->tipo_cliente_solicitud,"5"=>$reg->observaciones,"6"=>$reg->forma_de_pago,"7"=>$reg->fecha_estimada_solicitud,"8"=>$reg->usuario_idusuario,"9"=>$reg->cliente_idcliente,"10"=>$reg->total_solicitud,"11"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarsolicitud':
     $rspta=$solicitud->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idsolicitud.'">'.$reg->numero_solicitud.'</option>';

             }
	break;

}
    
?>
    