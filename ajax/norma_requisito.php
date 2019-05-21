
<?php
    require_once "../modelos/Norma_requisito.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$norma_requisito=new Norma_requisito();

$idnorma_requisito=isset($_POST["idnorma_requisito"])? limpiarCadena($_POST["idnorma_requisito"]):"";$norma=isset($_POST["norma"])? limpiarCadena($_POST["norma"]):"";$descripcion_requisito=isset($_POST["descripcion_requisito"])? limpiarCadena($_POST["descripcion_requisito"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idnorma_requisito)){
        $rspta=$norma_requisito->insertar($norma,$descripcion_requisito);
        echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$norma_requisito->editar($idnorma_requisito,$norma,$descripcion_requisito);
        echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$norma_requisito->desactivar($idnorma_requisito);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$norma_requisito->activar($idnorma_requisito);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$norma_requisito->mostrar($idnorma_requisito);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$norma_requisito->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idnorma_requisito.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idnorma_requisito.')"><i class="entypo-check"></i>Desactivar</a>':'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idnorma_requisito.')"><i class="entypo-pencil"></i>Editar</a>'.' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idnorma_requisito.')"><i class="entypo-cancel"></i>Activar</a>',"1"=>$reg->norma,"2"=>$reg->descripcion_requisito,"3"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;

    case 'listarRequi':
		$rspta=$norma_requisito->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
         "0"=>'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="agregarRequici('.$reg->idnorma_requisito.',\''.$reg->norma.'\')"><i class="entypo-pencil"></i>Editar</a>',
         "1"=>$reg->norma,
         "2"=>$reg->descripcion_requisito);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;

   
    
    case 'mostrarnorma_requisito':
     $rspta=$norma_requisito->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idnorma_requisito.'">'.$reg->norma.'</option>';

             }
	break;

}
    
?>
    