
<?php
    require_once "../modelos/Alumnos.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$alumnos=new Alumnos();

$idalumno=isset($_POST["idalumno"])? limpiarCadena($_POST["idalumno"]):"";$cedula=isset($_POST["cedula"])? limpiarCadena($_POST["cedula"]):"";$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";$direccion=isset($_POST["direccion"])? limpiarCadena($_POST["direccion"]):"";$telefono=isset($_POST["telefono"])? limpiarCadena($_POST["telefono"]):"";$imagen=isset($_POST["imagen"])? limpiarCadena($_POST["imagen"]):"";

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
				move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/alumnos/" . $imagen);
			}
		}
    
    if (empty($idalumno)){
        $rspta=$alumnos->insertar($cedula,$nombre,$direccion,$telefono,$imagen);
        echo $rspta;
    }
    else {
        $rspta=$alumnos->editar($idalumno,$cedula,$nombre,$direccion,$telefono,$imagen);
        echo $rspta;
    }
    break;
    
    case 'desactivar':
		$rspta=$alumnos->desactivar($idalumno);
 		echo $rspta;
    break;
    
	case  'activar':
		$rspta=$alumnos->activar($idalumno);
 		echo $rspta;
	break;

	case 'mostrar':
		$rspta=$alumnos->mostrar($idalumno);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$alumnos->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->estado)?'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('.$reg->idalumno.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="desactivar('.$reg->idalumno.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('.$reg->idalumno.')"><i class="ti-pencil-alt"></i></button>'.' <button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="activar('.$reg->idalumno.')"><i class="fa fa-check"></i></button>',"1"=>$reg->cedula,"2"=>$reg->nombre,"3"=>$reg->direccion,"4"=>$reg->telefono,"5"=>'<img class="thumbnail zoom" src="../files/alumnos/'.$reg->imagen.'" height="50px" width="50px">',"6"=>($reg->estado)?'<span class="label label-success label-rouded">Activado</span>':'<span class="label label-danger label-rouded">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case 'mostraralumnos':
     $rspta=$alumnos->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value"'.$reg->idalumno.'">'.$reg->cedula.'</option>';

             }
	break;

}
    
?>
    