
<?php
    require_once "../modelos/Tipo_muestra.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$tipo_muestra=new Tipo_muestra();

$idtipo_muestra=isset($_POST["idtipo_muestra"])? limpiarCadena($_POST["idtipo_muestra"]):"";$tipo=isset($_POST["tipo"])? limpiarCadena($_POST["tipo"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idtipo_muestra)){
        $rspta=$tipo_muestra->insertar($tipo);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$tipo_muestra->editar($idtipo_muestra,$tipo);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$tipo_muestra->desactivar($idtipo_muestra);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$tipo_muestra->activar($idtipo_muestra);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$tipo_muestra->mostrar($idtipo_muestra);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$tipo_muestra->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idtipo_muestra.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idtipo_muestra.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idtipo_muestra.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idtipo_muestra.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->tipo,"2"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrartipo_muestra':
     $rspta=$tipo_muestra->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idtipo_muestra.'">'.$reg->tipo.'</option>';

             }
	break;

}
    
?>
    