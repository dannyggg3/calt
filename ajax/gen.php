<?php
require "../config/Conexion.php";
$idtabla=isset($_POST["idtabla"])? limpiarCadena($_POST["idtabla"]):"";
$idprincipal=isset($_POST["idprincipal"])? limpiarCadena($_POST["idprincipal"]):"";


switch ($_GET["op"]){

    

case 'generar':

####-------------------------------------------------MODELO------------------------------------------------------#########

$miModelo = fopen("../modelos/".ucwords($idtabla).".php", "w") or die("No se puede abrir/crear el archivo!");

   $atributos=$_POST['atributos'];
   $tipoatributo=$_POST['tipoatributo']; 

    $num_modelo=0;

     //
     $modelosVariable="";
     $modeloSinVariable="";
     $modeloVariableSQL="";
     $modeloVariableEditarSQL="";
     //imagen
     $imagen=false;
     $nombreAtributoImagen="";
    
     //variables ajax
     $ajaxVariables='$'.$idprincipal.'=isset($_POST["'.$idprincipal.'"])? limpiarCadena($_POST["'.$idprincipal.'"]):"";';

    //variables listar

    $variablesListar='"0"=>($reg->estado)?'."'".'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('."'.".'$reg->'.$idprincipal.".'".')"><i class="ti-pencil-alt"></i></button>'."'.".
    "' ".'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="desactivar('."'.".'$reg->'.$idprincipal.".'".')"><i class="fa fa-close"></i></button>'."':".
    "'".'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="mostrar('."'.".'$reg->'.$idprincipal.".'".')"><i class="ti-pencil-alt"></i></button>'."'.".
    "' ".'<button class="btn btn-info btn-outline btn-circle btn-sm m-r-5" onclick="activar('."'.".'$reg->'.$idprincipal.".'".')"><i class="fa fa-check"></i></button>'."',";
                     

     while ($num_modelo < count($atributos)) {
       $modelosVariable.='$'.$atributos[$num_modelo].',';
       $modeloSinVariable.=$atributos[$num_modelo].',';
       $modeloVariableSQL.="'$".$atributos[$num_modelo]."',";
       $modeloVariableEditarSQL.=$atributos[$num_modelo]."='$".$atributos[$num_modelo]."',";
       $ajaxVariables.='$'.$atributos[$num_modelo].'=isset($_POST["'.$atributos[$num_modelo].'"])? limpiarCadena($_POST["'.$atributos[$num_modelo].'"]):"";';

       //imagen
       if($tipoatributo[$num_modelo]=="1")
       {
        $imagen=true;
        $nombreAtributoImagen=$atributos[$num_modelo];
       }
        //listar
            
        $variablesListar.='"'.($num_modelo+1).'"=>$reg->'.$atributos[$num_modelo].',';
      
       $num_modelo=$num_modelo+1;
     }

     $variablesListar.='"'.($num_modelo+1).'"=>($reg->estado)?'."'".'<span class="label label-success label-rouded">Activado</span>'."':".
     "'".'<span class="label label-danger label-rouded">Desactivado</span>'."'";

     //

    $modelo='
<?php
    require "../config/Conexion.php";
    
    Class '.ucwords($idtabla).'
    {
      public function _construct(){
    
      }
    
      public function insertar('.rtrim($modelosVariable,',').'){
        $sql="INSERT INTO '.$idtabla.' ('.rtrim($modeloSinVariable,',').')
         VALUES ('.rtrim($modeloVariableSQL,',').')";
        return ejecutarConsulta($sql);
      }

      public function editar($'.$idprincipal.','.rtrim($modelosVariable,',').'){
        $sql="UPDATE '.$idtabla.' SET 
        '.rtrim($modeloVariableEditarSQL,',').'
         WHERE '.$idprincipal."= '$".$idprincipal."'".'";'.'
        return ejecutarConsulta($sql);
      }

       public function desactivar($'.$idprincipal.'){
        $sql="UPDATE '.$idtabla.' SET estado='."'0'".'  WHERE '.$idprincipal."= '$".$idprincipal."'".' ";
        return ejecutarConsulta($sql);
        }

        public function activar($'.$idprincipal.'){
        $sql="UPDATE '.$idtabla.' SET estado='."'1'".'  WHERE '.$idprincipal."= '$".$idprincipal."'".' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($'.$idprincipal.'){
        $sql="SELECT * FROM '.$idtabla.' WHERE '.$idprincipal."= '$".$idprincipal."'".' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM '.$idtabla.'";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM '.$idtabla.' where estado=1";
        return ejecutarConsulta($sql);
        }

        '
      ."
    }
?>";



####-------------------------------------------------AJAX------------------------------------------------------#########

$miAjax = fopen("../ajax/".$idtabla.".php", "w") or die("No se puede abrir/crear el archivo!");

$ajax='
<?php
    require_once "../modelos/'.ucwords($idtabla).'.php";
//if (strlen(session_id()) < 1)
//    session_start();
    
$'.$idtabla.'=new '.ucwords($idtabla).'();

'.$ajaxVariables.'

switch ($_GET["op"]){
    case '."'guardaryeditar'".':
';
if($imagen==true)
{
    $ajax.='
    if (!file_exists($_FILES["'.$nombreAtributoImagen.'"]["tmp_name"]) || !is_uploaded_file($_FILES["'.$nombreAtributoImagen.'"]["tmp_name"]))
		{
			$'.$nombreAtributoImagen.'=$_POST["imagenactual"];
		}
		else 
		{
			$ext = explode(".", $_FILES["'.$nombreAtributoImagen.'"]["name"]);
			if ($_FILES["'.$nombreAtributoImagen.'"]["type"] == "image/jpg" || $_FILES["'.$nombreAtributoImagen.'"]["type"] == "image/jpeg" || $_FILES["'.$nombreAtributoImagen.'"]["type"] == "image/png")
			{
				$'.$nombreAtributoImagen.' = round(microtime(true)) . "." . end($ext);
				move_uploaded_file($_FILES["'.$nombreAtributoImagen.'"]["tmp_name"], "../files/'.$idtabla.'/" . $'.$nombreAtributoImagen.');
			}
		}
    ';
}

    $ajax.='
    if (empty($'.$idprincipal.')){
        $rspta=$'.$idtabla.'->insertar('.rtrim($modelosVariable,',').');
        echo $rspta;
    }
    else {
        $rspta=$'.$idtabla.'->editar($'.$idprincipal.','.rtrim($modelosVariable,',').');
        echo $rspta;
    }
    break;
    
    case '."'desactivar'".':
		$rspta=$'.$idtabla.'->desactivar($'.$idprincipal.');
 		echo $rspta;
    break;
    
	case  '."'activar'".':
		$rspta=$'.$idtabla.'->activar($'.$idprincipal.');
 		echo $rspta;
	break;

	case '."'mostrar'".':
		$rspta=$'.$idtabla.'->mostrar($'.$idprincipal.');
 		echo json_encode($rspta);
    break;
    
    case '."'listar'".':
		$rspta=$alumnos->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				'.$variablesListar.'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case '."'mostrar".$idtabla."'".':
     $rspta=$'.$idtabla.'->select();
     echo "<option value="" > -- SELECCIONE --- </option>";
     while ($reg = $rspta->fetch_object())
             {
                

             }
	break;

}
    
?>
    ';

####-------------------------------------------------VISTA------------------------------------------------------#########



fwrite($miModelo, $modelo);
fclose($miModelo);
####---------------------##
fwrite($miAjax, $ajax);
fclose($miAjax);
####---------------------##

echo $modelo;
    break;
}
?>
