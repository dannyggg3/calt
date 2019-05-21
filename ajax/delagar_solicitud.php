
<?php
    require_once "../modelos/Delagar_solicitud.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$delagar_solicitud=new Delagar_solicitud();

$iddelagar_solicitud=isset($_POST["iddelagar_solicitud"])? limpiarCadena($_POST["iddelagar_solicitud"]):"";
$usuario_idusuario=isset($_POST["usuario_idusuario"])? limpiarCadena($_POST["usuario_idusuario"]):"";
$solicitud_idsolicitud=isset($_POST["solicitud_idsolicitud"])? limpiarCadena($_POST["solicitud_idsolicitud"]):"";
$solicitud_empresa_idsolicitud_empresa=isset($_POST["solicitud_empresa_idsolicitud_empresa"])? limpiarCadena($_POST["solicitud_empresa_idsolicitud_empresa"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($iddelagar_solicitud)){
        $rspta=$delagar_solicitud->insertar($usuario_idusuario,$solicitud_idsolicitud,$solicitud_empresa_idsolicitud_empresa);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$delagar_solicitud->editar($iddelagar_solicitud,$usuario_idusuario);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$delagar_solicitud->desactivar($iddelagar_solicitud);
 		 echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$delagar_solicitud->activar($iddelagar_solicitud);
 		 echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$delagar_solicitud->mostrar($iddelagar_solicitud);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$delagar_solicitud->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>'<a class="btn btn-info btn-sm" onclick="mostrar('.$reg->iddelagar_solicitud.')"><i class="entypo-pencil"></i></a>',
         "1"=>$reg->numero_solicitud,
         "2"=>$reg->numero_orden_trabajo_solicitud,
         "3"=>$reg->fecha_solicitud,
         "4"=>$reg->nombre_cliente,
         "5"=>$reg->nombre_usuario
 				);
     }

     $rspta=$delagar_solicitud->listar_empresa();
     while ($reg=$rspta->fetch_object()){
      $data[]=array(
        "0"=>'<a class="btn btn-info btn-sm" onclick="mostrar('.$reg->iddelagar_solicitud.')"><i class="entypo-pencil"></i></a>',
        "1"=>$reg->numero_solicitud,
        "2"=>$reg->numero_orden_trabajo_solicitud,
        "3"=>$reg->fecha_solicitud,
        "4"=>$reg->nombre_empresa,
        "5"=>$reg->nombre_usuario
        );
    }
     
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrardelagar_solicitud':
     $rspta=$delagar_solicitud->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->iddelagar_solicitud.'">'.$reg->usuario_idusuario.'</option>';

             }
	break;

}
    
?>
    