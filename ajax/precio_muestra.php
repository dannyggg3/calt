
<?php
    require_once "../modelos/Precio_muestra.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$precio_muestra=new Precio_muestra();

$idprecio_muestra=isset($_POST["idprecio_muestra"])? limpiarCadena($_POST["idprecio_muestra"]):"";$precio=isset($_POST["precio"])? limpiarCadena($_POST["precio"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idprecio_muestra)){
        $rspta=$precio_muestra->insertar($precio);
        echo $rspta;
    }
    else {
        $rspta=$precio_muestra->editar($idprecio_muestra,$precio);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$precio_muestra->desactivar($idprecio_muestra);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$precio_muestra->activar($idprecio_muestra);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$precio_muestra->mostrar($idprecio_muestra);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$precio_muestra->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idprecio_muestra.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="desactivar('.$reg->idprecio_muestra.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idprecio_muestra.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="activar('.$reg->idprecio_muestra.')"><i class="fa fa-check"></i></button>',"1"=>$reg->precio,"2"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarprecio_muestra':
     $rspta=$precio_muestra->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value"'.$reg->idprecio_muestra.'">'.$reg->precio.'</option>';

             }
	break;

}
    
?>
    