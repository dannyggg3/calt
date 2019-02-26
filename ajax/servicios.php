
<?php
    require_once "../modelos/Servicios.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$servicios=new Servicios();

$idservicios=isset($_POST["idservicios"])? limpiarCadena($_POST["idservicios"]):"";$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";$laboratorio_idlaboratorio=isset($_POST["laboratorio_idlaboratorio"])? limpiarCadena($_POST["laboratorio_idlaboratorio"]):"";$unidad_idunidad=isset($_POST["unidad_idunidad"])? limpiarCadena($_POST["unidad_idunidad"]):"";$tiempo_entrega_idtiempo_entrega=isset($_POST["tiempo_entrega_idtiempo_entrega"])? limpiarCadena($_POST["tiempo_entrega_idtiempo_entrega"]):"";$precio_muestra_idprecio_muestra=isset($_POST["precio_muestra_idprecio_muestra"])? limpiarCadena($_POST["precio_muestra_idprecio_muestra"]):"";$tipo_muestra_idtipo_muestra=isset($_POST["tipo_muestra_idtipo_muestra"])? limpiarCadena($_POST["tipo_muestra_idtipo_muestra"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idservicios)){
        $rspta=$servicios->insertar($nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra);
        echo $rspta;
    }
    else {
        $rspta=$servicios->editar($idservicios,$nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$servicios->desactivar($idservicios);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$servicios->activar($idservicios);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$servicios->mostrar($idservicios);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$servicios->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idservicios.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="desactivar('.$reg->idservicios.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idservicios.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="activar('.$reg->idservicios.')"><i class="fa fa-check"></i></button>',"1"=>$reg->nombre,"2"=>$reg->laboratorio_idlaboratorio,"3"=>$reg->unidad_idunidad,"4"=>$reg->tiempo_entrega_idtiempo_entrega,"5"=>$reg->precio_muestra_idprecio_muestra,"6"=>$reg->tipo_muestra_idtipo_muestra,"7"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarservicios':
     $rspta=$servicios->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value"'.$reg->idservicios.'">'.$reg->nombre.'</option>';

             }
	break;

}
    
?>
    