
<?php
    require_once "../modelos/Metodo_ensayo.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$metodo_ensayo=new Metodo_ensayo();

$idmetodo_ensayo=isset($_POST["idmetodo_ensayo"])? limpiarCadena($_POST["idmetodo_ensayo"]):"";$metodo=isset($_POST["metodo"])? limpiarCadena($_POST["metodo"]):"";$descripcion_ensayo=isset($_POST["descripcion_ensayo"])? limpiarCadena($_POST["descripcion_ensayo"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idmetodo_ensayo)){
        $rspta=$metodo_ensayo->insertar($metodo,$descripcion_ensayo);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$metodo_ensayo->editar($idmetodo_ensayo,$metodo,$descripcion_ensayo);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$metodo_ensayo->desactivar($idmetodo_ensayo);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$metodo_ensayo->activar($idmetodo_ensayo);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$metodo_ensayo->mostrar($idmetodo_ensayo);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$metodo_ensayo->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idmetodo_ensayo.')"><i class="entypo-pencil"></i>Editar</a>'.
         ' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idmetodo_ensayo.')"><i class="entypo-check"></i>Desactivar</a>':
         '<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idmetodo_ensayo.')"><i class="entypo-pencil"></i>Editar</a>'.
         ' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idmetodo_ensayo.')"><i class="entypo-cancel"></i>Activar</a>',
         "1"=>$reg->metodo,
         "2"=>$reg->descripcion_ensayo,
         "3"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':
         '<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;

    case 'listarServicios':
		$rspta=$metodo_ensayo->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="agregarMetodoEnsayo('.$reg->idmetodo_ensayo.',\''.$reg->metodo.'\')"><i class="entypo-pencil"></i>Añadir</a>',
         "1"=>$reg->metodo,
         "2"=>$reg->descripcion_ensayo
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;

    
    case 'mostrarmetodo_ensayo':
     $rspta=$metodo_ensayo->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idmetodo_ensayo.'">'.$reg->metodo.'</option>';

             }
	break;

}
    
?>
    