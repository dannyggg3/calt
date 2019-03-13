
<?php
    require_once "../modelos/Servicios.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$servicios=new Servicios();

$idservicios=isset($_POST["idservicios"])? limpiarCadena($_POST["idservicios"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";
$laboratorio_idlaboratorio=isset($_POST["laboratorio_idlaboratorio"])? limpiarCadena($_POST["laboratorio_idlaboratorio"]):"";
$unidad_idunidad=isset($_POST["unidad_idunidad"])? limpiarCadena($_POST["unidad_idunidad"]):"";
$tiempo_entrega_idtiempo_entrega=isset($_POST["tiempo_entrega_idtiempo_entrega"])? limpiarCadena($_POST["tiempo_entrega_idtiempo_entrega"]):"";
$precio_muestra_idprecio_muestra=isset($_POST["precio_muestra_idprecio_muestra"])? limpiarCadena($_POST["precio_muestra_idprecio_muestra"]):"";
$tipo_muestra_idtipo_muestra=isset($_POST["tipo_muestra_idtipo_muestra"])? limpiarCadena($_POST["tipo_muestra_idtipo_muestra"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idservicios)){
        $rspta=$servicios->insertar($nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra,$_POST["idmetodo_ensayo"],$_POST["idnorma_requisito"]);
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$servicios->editar($idservicios,$nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra,$_POST["idmetodo_ensayo"],$_POST["idnorma_requisito"]);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$servicios->desactivar($idservicios);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$servicios->activar($idservicios);
 		echo $rspta ? "1" : "0";
  break;
  
  
	case 'mostrar':
		$rspta=$servicios->mostrar($idservicios);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$servicios->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){

      $respMetodo=$servicios->listarMetodos($reg->idservicios);
      $metodo="";
      while ($regMetodo=$respMetodo->fetch_object()){
        $metodo.=$regMetodo->metodo." : ".$regMetodo->descripcion_ensayo."; ";
      }

      $respRequeri=$servicios->listarRequici($reg->idservicios);
      $requicitos="";

      while ($regRequeri=$respRequeri->fetch_object()){
        $requicitos.=$regRequeri->norma." : ".$regRequeri->descripcion_requisito."; ";
      }

      // "0"=>($reg->estado)?'<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idservicios.')"><i class="entypo-pencil"></i>Editar</a>'.
      // ' <a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idservicios.')"><i class="entypo-check"></i>Desactivar</a>':
      // '<a class="btn btn-info btn-sm btn-icon icon-left" onclick="mostrar('.$reg->idservicios.')"><i class="entypo-pencil"></i>Editar</a>'.
      // ' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idservicios.')"><i class="entypo-cancel"></i>Activar</a>',
      
 			$data[]=array(
         "0"=>($reg->estado)?'<a class="btn btn-danger btn-sm btn-icon icon-left" onclick="desactivar('.$reg->idservicios.')"><i class="entypo-check"></i>Desactivar</a>':
         ' <a class="btn btn-green btn-sm btn-icon icon-left" onclick="activar('.$reg->idservicios.')"><i class="entypo-cancel"></i>Activar</a>',
         "1"=>$reg->nombre,
         "2"=>$reg->nombre_laboratorio,
         "3"=>$reg->nombre_unidad,
         "4"=>$reg->tiempo,
         "5"=>$reg->precio,
         "6"=>$reg->tipo,
         "7"=>$metodo,
         "8"=>$requicitos,
         "9"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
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
               echo '<option value="'.$reg->idservicios.'">'.$reg->nombre.'</option>';

             }
	break;

}
    
?>
    