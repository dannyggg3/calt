
<?php
    require_once "../modelos/Tiempo_entrega.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$tiempo_entrega=new Tiempo_entrega();

$idtiempo_entrega=isset($_POST["idtiempo_entrega"])? limpiarCadena($_POST["idtiempo_entrega"]):"";$tiempo=isset($_POST["tiempo"])? limpiarCadena($_POST["tiempo"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idtiempo_entrega)){
        $rspta=$tiempo_entrega->insertar($tiempo);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$tiempo_entrega->editar($idtiempo_entrega,$tiempo);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$tiempo_entrega->desactivar($idtiempo_entrega);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$tiempo_entrega->activar($idtiempo_entrega);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$tiempo_entrega->mostrar($idtiempo_entrega);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$tiempo_entrega->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idtiempo_entrega.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idtiempo_entrega.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idtiempo_entrega.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idtiempo_entrega.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->tiempo,"2"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrartiempo_entrega':
     $rspta=$tiempo_entrega->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idtiempo_entrega.'">'.$reg->tiempo.'</option>';

             }
	break;

}
    
?>
    