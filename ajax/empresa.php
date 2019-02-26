
<?php
    require_once "../modelos/Empresa.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$empresa=new Empresa();

$idempresa=isset($_POST["idempresa"])? limpiarCadena($_POST["idempresa"]):"";$ruc_empresa=isset($_POST["ruc_empresa"])? limpiarCadena($_POST["ruc_empresa"]):"";$codigo_empresa=isset($_POST["codigo_empresa"])? limpiarCadena($_POST["codigo_empresa"]):"";$nombre_empresa=isset($_POST["nombre_empresa"])? limpiarCadena($_POST["nombre_empresa"]):"";$ciudad_empresa=isset($_POST["ciudad_empresa"])? limpiarCadena($_POST["ciudad_empresa"]):"";$direccion_empresa=isset($_POST["direccion_empresa"])? limpiarCadena($_POST["direccion_empresa"]):"";$telefono_empresa=isset($_POST["telefono_empresa"])? limpiarCadena($_POST["telefono_empresa"]):"";$email_empresa=isset($_POST["email_empresa"])? limpiarCadena($_POST["email_empresa"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (empty($idempresa)){
        $rspta=$empresa->insertar($ruc_empresa,$codigo_empresa,$nombre_empresa,$ciudad_empresa,$direccion_empresa,$telefono_empresa,$email_empresa);
        echo $rspta;
    }
    else {
        $rspta=$empresa->editar($idempresa,$ruc_empresa,$codigo_empresa,$nombre_empresa,$ciudad_empresa,$direccion_empresa,$telefono_empresa,$email_empresa);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$empresa->desactivar($idempresa);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$empresa->activar($idempresa);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$empresa->mostrar($idempresa);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$empresa->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idempresa.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="desactivar('.$reg->idempresa.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idempresa.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="activar('.$reg->idempresa.')"><i class="fa fa-check"></i></button>',"1"=>$reg->ruc_empresa,"2"=>$reg->codigo_empresa,"3"=>$reg->nombre_empresa,"4"=>$reg->ciudad_empresa,"5"=>$reg->direccion_empresa,"6"=>$reg->telefono_empresa,"7"=>$reg->email_empresa,"8"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarempresa':
     $rspta=$empresa->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value"'.$reg->idempresa.'">'.$reg->ruc_empresa.'</option>';

             }
	break;

}
    
?>
    