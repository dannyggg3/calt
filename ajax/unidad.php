
<?php
    require_once "../modelos/Unidad.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$unidad=new Unidad();

$idunidad=isset($_POST["idunidad"])? limpiarCadena($_POST["idunidad"]):"";$nombre_unidad=isset($_POST["nombre_unidad"])? limpiarCadena($_POST["nombre_unidad"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idunidad)){
        $rspta=$unidad->insertar($nombre_unidad);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$unidad->editar($idunidad,$nombre_unidad);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$unidad->desactivar($idunidad);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$unidad->activar($idunidad);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$unidad->mostrar($idunidad);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$unidad->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idunidad.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idunidad.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idunidad.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idunidad.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->nombre_unidad,"2"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarunidad':
     $rspta=$unidad->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idunidad.'">'.$reg->nombre_unidad.'</option>';

             }
	break;

}
    
?>
    