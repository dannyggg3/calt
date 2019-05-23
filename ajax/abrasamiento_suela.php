
<?php
    require_once "../modelos/Abrasamiento_suela.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$abrasamiento=new Abrasamiento_suela();


$idtipo_ensayo_solicitd=isset($_POST["idtipo_ensayo_solicitd"])? limpiarCadena($_POST["idtipo_ensayo_solicitd"]):"";
$tipo_cliente=isset($_POST["tipo_cliente"])? limpiarCadena($_POST["tipo_cliente"]):"";
$id_cliente=isset($_POST["id_cliente"])? limpiarCadena($_POST["id_cliente"]):"";
$v0=isset($_POST["v0"])? limpiarCadena($_POST["v0"]):"";
$v1=isset($_POST["v1"])? limpiarCadena($_POST["v1"]):"";
$v2=isset($_POST["v2"])? limpiarCadena($_POST["v2"]):"";
$v3=isset($_POST["v3"])? limpiarCadena($_POST["v3"]):"";
$v4=isset($_POST["v4"])? limpiarCadena($_POST["v4"]):"";
$v5=isset($_POST["v5"])? limpiarCadena($_POST["v5"]):"";
$v6=isset($_POST["v6"])? limpiarCadena($_POST["v6"]):"";
$v7=isset($_POST["v7"])? limpiarCadena($_POST["v7"]):"";
$v8=isset($_POST["v8"])? limpiarCadena($_POST["v8"]):"";
$v9=isset($_POST["v9"])? limpiarCadena($_POST["v9"]):"";
$v10=isset($_POST["v10"])? limpiarCadena($_POST["v10"]):"";
$v11=isset($_POST["v11"])? limpiarCadena($_POST["v11"]):"";
$v12=isset($_POST["v12"])? limpiarCadena($_POST["v12"]):"";
$v13=isset($_POST["v13"])? limpiarCadena($_POST["v13"]):"";
$v14=isset($_POST["v14"])? limpiarCadena($_POST["v14"]):"";
$v15=isset($_POST["v15"])? limpiarCadena($_POST["v15"]):"";
$v16=isset($_POST["v16"])? limpiarCadena($_POST["v16"]):"";
$v17=isset($_POST["v17"])? limpiarCadena($_POST["v17"]):"";
$v18=isset($_POST["v18"])? limpiarCadena($_POST["v18"]):"";
$v19=isset($_POST["v19"])? limpiarCadena($_POST["v19"]):"";
$v20=isset($_POST["v20"])? limpiarCadena($_POST["v20"]):"";
$v21=isset($_POST["v21"])? limpiarCadena($_POST["v21"]):"";
$v22=isset($_POST["v22"])? limpiarCadena($_POST["v22"]):"";
$v23=isset($_POST["v23"])? limpiarCadena($_POST["v23"]):"";
$v24=isset($_POST["v24"])? limpiarCadena($_POST["v24"]):"";
$v25=isset($_POST["v25"])? limpiarCadena($_POST["v25"]):"";
$v26=isset($_POST["v26"])? limpiarCadena($_POST["v26"]):"";
$v27=isset($_POST["v27"])? limpiarCadena($_POST["v27"]):"";
$v28=isset($_POST["v28"])? limpiarCadena($_POST["v28"]):"";
$v29=isset($_POST["v29"])? limpiarCadena($_POST["v29"]):"";
$v30=isset($_POST["v30"])? limpiarCadena($_POST["v30"]):"";
$v31=isset($_POST["v31"])? limpiarCadena($_POST["v31"]):"";
$v32=isset($_POST["v32"])? limpiarCadena($_POST["v32"]):"";
$v33=isset($_POST["v33"])? limpiarCadena($_POST["v33"]):"";
$v34=isset($_POST["v34"])? limpiarCadena($_POST["v34"]):"";
$v35=isset($_POST["v35"])? limpiarCadena($_POST["v35"]):"";
$v36=isset($_POST["v36"])? limpiarCadena($_POST["v36"]):"";
$v37=isset($_POST["v37"])? limpiarCadena($_POST["v37"]):"";
$v38=isset($_POST["v38"])? limpiarCadena($_POST["v38"]):"";
$v39=isset($_POST["v39"])? limpiarCadena($_POST["v39"]):"";
$v40=isset($_POST["v40"])? limpiarCadena($_POST["v40"]):"";
$v41=isset($_POST["v41"])? limpiarCadena($_POST["v41"]):"";
$v42=isset($_POST["v42"])? limpiarCadena($_POST["v42"]):"";
$v43=isset($_POST["v43"])? limpiarCadena($_POST["v43"]):"";
$v44=isset($_POST["v44"])? limpiarCadena($_POST["v44"]):"";
$v45=isset($_POST["v45"])? limpiarCadena($_POST["v45"]):"";


switch ($_GET["op"]){

    case 'guardaryeditar':

    if (empty($idtipo_ensayo_solicitd)){
        $rspta=$abrasamiento->insertar($tipo_cliente,$id_cliente,$v0,$v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10,$v11,$v12,$v13,$v14,$v15,$v16,$v17,$v18,$v19,$v20,$v21,$v22,$v23,$v24,$v25,$v26,$v27,$v28,$v29,
        $v30,$v31,$v32,$v33,$v34,$v35,$v36,$v37,$v38,$v39,$v40,$v41,$v42,$v43,$v44,$v45);
     
         echo $rspta ? "1" : "0";
    }
    else {
        $rspta=$abrasamiento->editar($idtipo_ensayo_solicitd,$tipo_cliente,
        $id_cliente,$v0,$v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10,$v11,$v12,$v13,$v14,$v15,$v16,$v17,$v18,$v19,$v20,$v21,$v22,$v23,$v24,$v25,$v26,$v27,$v28,$v29,
        $v30,$v31,$v32,$v33,$v34,$v35,$v36,$v37,$v38,$v39,$v40,$v41,$v42,$v43,$v44,$v45);
         echo $rspta ? "1" : "0";
    }
    break;
    
    case 'desactivar':
		$rspta=$abrasamiento->desactivar($idcliente);
 		echo $rspta ? "1" : "0";
    break;
    
	case  'activar':
		$rspta=$abrasamiento->activar($idcliente);
 		echo $rspta ? "1" : "0";
	break;

	case 'mostrar':
		$rspta=$abrasamiento->mostrar($idcliente);
 		echo json_encode($rspta);
    break;
    
    case 'listar':

		$rspta=$abrasamiento->listar();
         $data= Array();
         $url='../reportes/abrasamiento_suela.php?id=';
 		while ($reg=$rspta->fetch_object()){
            $numero_solicitud='';
            $codigo_cliente='';
            $nombre_cliente='';

            if($reg->tipo_cliente=='Clientes'){
                $rsptaDatos=$abrasamiento->datosClienteSolicits($reg->solicitud_idsolicitud);
                $regDatos=$rsptaDatos->fetch_object();
                $numero_solicitud=$regDatos->numero_solicitud;
                $codigo_cliente=$regDatos->codigo_cliente;
                $nombre_cliente=$regDatos->nombre_cliente;
            }else{
                $rsptaDatos=$abrasamiento->datosEmpresaSolicitd($reg->solicitud_empresa_idsolicitud_empresa);
                $regDatos=$rsptaDatos->fetch_object();
                $numero_solicitud=$regDatos->numero_solicitud;
                $codigo_cliente=$regDatos->codigo_empresa;
                $nombre_cliente=$regDatos->nombre_empresa;

            }

 			$data[]=array(

         "0"=>' <a class="btn btn-info btn-sm" onclick="mostrar('.$reg->idtipo_ensayo_solicitd.')"><i class="entypo-eye"></i></a>'.
         ' <a target="_blank" href="'.$url.$reg->idtipo_ensayo_solicitd.'" class="btn btn-primary btn-sm" ><i class="entypo-export"></i></a>',
         "1"=>$reg->tipo_cliente,
         "2"=>$reg->fecha,
         "3"=>$numero_solicitud,
         "4"=>$codigo_cliente,
         "5"=>$nombre_cliente);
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
    case 'mostrarSolicit':

    $tipo_ensayo=$_GET['tipo'];

    if($tipo_ensayo=='Clientes'){
        $rspta=$abrasamiento->selectClientes();
        echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idsolicitud.'">'.$reg->numero_solicitud.' | '.$reg->codigo_cliente.' | '.$reg->nombre_cliente.'</option>';

             }
    }else{
        $rspta=$abrasamiento->selectEmpresas();
        echo '<option value="" > -- SELECCIONE --- </option>';
     while ($reg = $rspta->fetch_object())
             {
               echo '<option value="'.$reg->idsolicitud_empresa.'">'.$reg->numero_solicitud.' | '.$reg->codigo_empresa.' | '.$reg->nombre_empresa.'</option>';

             }

    }

    break;
    
   

}
    
?>
    