
<?php
    require_once "../modelos/Usuario.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$usuario=new Usuario();

$idusuario=isset($_POST["idusuario"])? limpiarCadena($_POST["idusuario"]):"";$nombre_usuario=isset($_POST["nombre_usuario"])? limpiarCadena($_POST["nombre_usuario"]):"";$cedula_usuario=isset($_POST["cedula_usuario"])? limpiarCadena($_POST["cedula_usuario"]):"";$telefono_usuario=isset($_POST["telefono_usuario"])? limpiarCadena($_POST["telefono_usuario"]):"";$ciudad_usuario=isset($_POST["ciudad_usuario"])? limpiarCadena($_POST["ciudad_usuario"]):"";$direccion_usuario=isset($_POST["direccion_usuario"])? limpiarCadena($_POST["direccion_usuario"]):"";$email_usuario=isset($_POST["email_usuario"])? limpiarCadena($_POST["email_usuario"]):"";$tipo_usuario=isset($_POST["tipo_usuario"])? limpiarCadena($_POST["tipo_usuario"]):"";$clave_usuario=isset($_POST["clave_usuario"])? limpiarCadena($_POST["clave_usuario"]):"";$imagen=isset($_POST["imagen"])? limpiarCadena($_POST["imagen"]):"";

switch ($_GET["op"]){
    case 'guardaryeditar':

    if (!file_exists($_FILES["imagen"]["tmp_name"]) || !is_uploaded_file($_FILES["imagen"]["tmp_name"]))
		{
			$imagen=$_POST["imagenactual"];
		}
		else 
		{
			$ext = explode(".", $_FILES["imagen"]["name"]);
			if ($_FILES["imagen"]["type"] == "image/jpg" || $_FILES["imagen"]["type"] == "image/jpeg" || $_FILES["imagen"]["type"] == "image/png")
			{
				$imagen = round(microtime(true)) . "." . end($ext);
				move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/usuario/" . $imagen);
			}
		}
    
    if (empty($idusuario)){
        $rspta=$usuario->insertar($nombre_usuario,$cedula_usuario,$telefono_usuario,$ciudad_usuario,$direccion_usuario,$email_usuario,$tipo_usuario,$clave_usuario,$imagen);
        echo $rspta;
    }
    else {
        $rspta=$usuario->editar($idusuario,$nombre_usuario,$cedula_usuario,$telefono_usuario,$ciudad_usuario,$direccion_usuario,$email_usuario,$tipo_usuario,$clave_usuario,$imagen);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$usuario->desactivar($idusuario);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$usuario->activar($idusuario);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$usuario->mostrar($idusuario);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$usuario->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
				 "0"=>($reg->estado)?'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idusuario.')"><i class="ti-pencil-alt"></i></button>'.
				 ' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="desactivar('.$reg->idusuario.')"><i class="fa fa-close"></i></button>':
				 '<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('.$reg->idusuario.')"><i class="ti-pencil-alt"></i></button>'.
				 ' <button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="activar('.$reg->idusuario.')"><i class="fa fa-check"></i></button>',
				 "1"=>$reg->nombre_usuario,
				 "2"=>$reg->cedula_usuario,
				 "3"=>$reg->telefono_usuario,
				 "4"=>$reg->ciudad_usuario,
				 "5"=>$reg->direccion_usuario,
				 "6"=>$reg->email_usuario,
				 "7"=>$reg->tipo_usuario,
				 "8"=>'<img class="thumbnail zoom" src="../files/usuario/'.$reg->imagen.'" height="50px" width="50px">',
				 "9"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>':'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostrarusuario':
     $rspta=$usuario->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idusuario.'">'.$reg->nombre_usuario.'</option>';

             }
	break;

}
    
?>
    