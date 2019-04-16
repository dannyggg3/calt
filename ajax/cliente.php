
<?php
    require_once "../modelos/Cliente.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$cliente=new Cliente();

// if(isset($_POST["idcliente"]))
// {
//   $idcliente=limpiarCadena($_POST["idcliente"]):
// }
// else{
//   $idcliente="";
// }

$idcliente=isset($_POST["idcliente"])? limpiarCadena($_POST["idcliente"]):"";
$cedula_cliente=isset($_POST["cedula_cliente"])? limpiarCadena($_POST["cedula_cliente"]):"";
$codigo_cliente=isset($_POST["codigo_cliente"])? limpiarCadena($_POST["codigo_cliente"]):"";
$nombre_cliente=isset($_POST["nombre_cliente"])? limpiarCadena($_POST["nombre_cliente"]):"";
$telefono_cliente=isset($_POST["telefono_cliente"])? limpiarCadena($_POST["telefono_cliente"]):"";
$ciudad_cliente=isset($_POST["ciudad_cliente"])? limpiarCadena($_POST["ciudad_cliente"]):"";
$direccion_cliente=isset($_POST["direccion_cliente"])? limpiarCadena($_POST["direccion_cliente"]):"";
$cargo_cliente=isset($_POST["cargo_cliente"])? limpiarCadena($_POST["cargo_cliente"]):"";
$email_cliente=isset($_POST["email_cliente"])? limpiarCadena($_POST["email_cliente"]):"";

switch ($_GET["op"]){

    case 'guardaryeditar':

    if (empty($idcliente)){
        $rspta=$cliente->insertar($cedula_cliente,$codigo_cliente,$nombre_cliente,$telefono_cliente,$ciudad_cliente,$direccion_cliente,$cargo_cliente,$email_cliente);
     
        //rspta= si se ejecuto la consulta va a ser igual a 1 y si ubo un erro 0
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$cliente->editar($idcliente,$cedula_cliente,$codigo_cliente,$nombre_cliente,$telefono_cliente,$ciudad_cliente,$direccion_cliente,$cargo_cliente,$email_cliente);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$cliente->desactivar($idcliente);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$cliente->activar($idcliente);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$cliente->mostrar($idcliente);
 		echo json_encode($rspta);
    break;
    
    case 'listar':
		$rspta=$cliente->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(

        //si el estado es 0 me muestra el boton para activar y si es 1 me muestra el boton para desactivarssss
         "0"=>($reg->estado)?' <a onclick="mostrar('.$reg->idcliente.')" class="btn btn-info btn-sm btn-icon icon-left"><i class="entypo-pencil"></i>Editar</a>'
         .' <a onclick="desactivar('.$reg->idcliente.')" class="btn btn-danger btn-sm btn-icon icon-left"><i class="entypo-check"></i>Desactivar</a>'
         :'<a onclick="mostrar('.$reg->idcliente.')" class="btn btn-info btn-sm btn-icon icon-left"><i class="entypo-pencil"></i>Editar</a>'.
         ' <a onclick="activar('.$reg->idcliente.')" class="btn btn-green btn-sm btn-icon icon-left"><i class="entypo-cancel"></i>Activar</a>',
         "1"=>$reg->cedula_cliente,
         "2"=>$reg->codigo_cliente,
         "3"=>$reg->nombre_cliente,
         "4"=>$reg->telefono_cliente,
         "5"=>$reg->ciudad_cliente,
         "6"=>$reg->direccion_cliente,
         "7"=>$reg->cargo_cliente,
         "8"=>$reg->email_cliente,
         "9"=>($reg->estado)?'<span class="btn btn-sm btn-rounded btn-green">Activado</span>'
         :'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'
 				);
     }
     //envio loos datos del array al datatable
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    

      //listar en los select
    case 'mostrarcliente':
     $rspta=$cliente->select();
     echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idcliente.'">'.$reg->nombre_cliente.' | '.$reg->cedula_cliente.'</option>';

             }
	break;

}
    
?>
    