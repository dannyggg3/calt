
<?php
    require_once "../modelos/Laboratorio.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$laboratorio=new Laboratorio();

$idlaboratorio=isset($_POST["idlaboratorio"])? limpiarCadena($_POST["idlaboratorio"]):"";$nombre_laboratorio=isset($_POST["nombre_laboratorio"])? limpiarCadena($_POST["nombre_laboratorio"]):"";$codigo_laboratorio=isset($_POST["codigo_laboratorio"])? limpiarCadena($_POST["codigo_laboratorio"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idlaboratorio)){
        $rspta=$laboratorio->insertar($nombre_laboratorio,$codigo_laboratorio);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$laboratorio->editar($idlaboratorio,$nombre_laboratorio,$codigo_laboratorio);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$laboratorio->desactivar($idlaboratorio);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$laboratorio->activar($idlaboratorio);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$laboratorio->mostrar($idlaboratorio);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$laboratorio->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idlaboratorio.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idlaboratorio.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idlaboratorio.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idlaboratorio.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->nombre_laboratorio,"2"=>$reg->codigo_laboratorio,"3"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarlaboratorio':
     $rspta=$laboratorio->select();

     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())

             {
               echo '<option value="'.$reg->idlaboratorio.'">'.$reg->nombre_laboratorio.'</option>';

             }
	   break;

}
    
?>
    