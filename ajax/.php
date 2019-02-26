
<?php
    require_once "../modelos/.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$=new ();

$=isset($_POST[""])? limpiarCadena($_POST[""]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($)){
        $rspta=$->insertar();
        echo $rspta;
    }
    else {
        $rspta=$->editar($,);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$->desactivar($);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$->activar($);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$->mostrar($);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('.$reg->.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="desactivar('.$reg->.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('.$reg->.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="activar('.$reg->.')"><i class="fa fa-check"></i></button>',"1"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrar':
     $rspta=$->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value"'.$reg->.'">'.$reg->.'</option>';

             }
	break;

}
    
?>
    