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

    $variablesListar='"0"=>($reg->estado)?'."'".'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('."'.".'$reg->'.$idprincipal.".'".')"><i class="ti-pencil-alt"></i></button>'."'.".
    "' ".'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="desactivar('."'.".'$reg->'.$idprincipal.".'".')"><i class="fa fa-close"></i></button>'."':".
    "'".'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="mostrar('."'.".'$reg->'.$idprincipal.".'".')"><i class="ti-pencil-alt"></i></button>'."'.".
    "' ".'<button class="btn btn-outline-primary btn-rounded m-r-0-5" onclick="activar('."'.".'$reg->'.$idprincipal.".'".')"><i class="fa fa-check"></i></button>'."',";
                     
    //variables limpiar js

    $limpiarJS='$("#'.$idprincipal.'").val("");';


    //variables mostrar js
    $mostrarJS='$("#'.$idprincipal.'").val(data.'.$idprincipal.');';

    //thead
    $thead='<th>Opciones</th>';

    //inputs
    $inputs='<div class="form-group  col-lg-3 col-md-3 col-sm-3 col-xs-12">
    <input type="hidden" name="'.$idprincipal.'" id="'.$idprincipal.'">
  </div>';
   


     while ($num_modelo < count($atributos)) {
       $modelosVariable.='$'.$atributos[$num_modelo].',';
       $modeloSinVariable.=$atributos[$num_modelo].',';
       $modeloVariableSQL.="'$".$atributos[$num_modelo]."',";
       $modeloVariableEditarSQL.=$atributos[$num_modelo]."='$".$atributos[$num_modelo]."',";
       $ajaxVariables.='$'.$atributos[$num_modelo].'=isset($_POST["'.$atributos[$num_modelo].'"])? limpiarCadena($_POST["'.$atributos[$num_modelo].'"]):"";';
       $thead.='<th>'.$atributos[$num_modelo].'</th>';
       //imagen
       if($tipoatributo[$num_modelo]=="1")
       {
        $imagen=true;
        $nombreAtributoImagen=$atributos[$num_modelo];
        $limpiarJS.='$("#imagenactual").val("");';
        $limpiarJS.='$("#imagenmuestra").attr("src", "");';
        $limpiarJS.='$("#imagenmuestra").hide();';
        //mostrar
        $mostrarJS.='$("#imagenmuestra").show();';
        $mostrarJS.='$("#imagenmuestra").attr("src", "../files/'.$idtabla.'/" + data.'.$nombreAtributoImagen.');';
        $mostrarJS.='$("#imagenactual").val(data.'.$nombreAtributoImagen.');';
        //listar
        $variablesListar.='"'.($num_modelo+1).'"=>'."'".'<img class="thumbnail zoom" src="../files/'.$idtabla.'/'."'.".'$reg->'.$nombreAtributoImagen.''.".'".'" height="50px" width="50px">'."'".',';
      
      
        $inputs.='<div class="form-group">
        <input type="file" class="form-control" name="'.$nombreAtributoImagen.'" id="'.$nombreAtributoImagen.'">
        <input type="hidden" name="imagenactual" id="imagenactual">
        <img src="" width="150px" height="120px" id="imagenmuestra">
        </div>';
      }
       else{
          //listar   
        $variablesListar.='"'.($num_modelo+1).'"=>$reg->'.$atributos[$num_modelo].',';
         //mostrar 
         $mostrarJS.='$("#'.$atributos[$num_modelo].'").val(data.'.$atributos[$num_modelo].');'; 

         //inputs
         $inputs.='<div class="form-group">
         <label for="'.$atributos[$num_modelo].'">'.$atributos[$num_modelo].'</label>
         <input type="text" class="form-control" id="'.$atributos[$num_modelo].'" name="'.$atributos[$num_modelo].'" required">
       </div>';
       }
        //limpiar js
        $limpiarJS.='$("#'.$atributos[$num_modelo].'").val("");';
       $num_modelo=$num_modelo+1;
     }

     $variablesListar.='"'.($num_modelo+1).'"=>($reg->estado)?'."'".'<span class="btn btn-sm btn-rounded btn-warning">Activado</span>'."':".
     "'".'<span class="btn btn-sm btn-rounded btn-danger">Desactivado</span>'."'";

     $thead.='<th>Estado</th>';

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
		$rspta=$'.$idtabla.'->listar();
		 $data= Array();
 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				'.$variablesListar.'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, 
 			"iTotalRecords"=>count($data), 
 			"iTotalDisplayRecords"=>count($data), 
 			"aaData"=>$data);
 		echo json_encode($results);

    break;
    
    case '."'mostrar".$idtabla."'".':
     $rspta=$'.$idtabla.'->select();
     echo '."'".'<option value="" > -- SELECCIONE --- </option>'."'".';
     while ($reg = $rspta->fetch_object())
             {
               echo '."'".'<option value"'."'.".'$reg->'.$idprincipal.'.'."'".'">'."'.".'$reg->'.$atributos[0].'.'."'".'</option>'."'".';

             }
	break;

}
    
?>
    ';

####-------------------------------------------------VISTA------------------------------------------------------#########
$miVista = fopen("../vistas/".$idtabla.".php", "w") or die("No se puede abrir/crear el archivo!");

$vista='
<?php
require "header.php";
?>
<div class="box box-block bg-white" id="listadoregistros">
<h5 class="m-b-1 primary">'.$idtabla.' <button type="submit" class="btn btn-outline-primary btn-rounded m-r-0-5" id="btnagregar" onclick="mostrarform(true)">Nuevo<i class="ti-plus m-l-0-5"></i></button></h5>
  <div class="table-responsive" >
  <table id="tbllistado" class="table table-sm table-striped table-bordered dataTable" role="grid" aria-describedby="table-2_info">
  <thead>
  '.$thead.'
  </thead>
  <tbody>                            
  </tbody>
  <tfoot>
  '.$thead.'
  </tfoot>
  </table>
  </div>
  </div>
  <div class="box box-block bg-white" id="formularioregistros">

    <h5 class="m-b-1 primary">FORMULARIO '.$idtabla.'</h5>

    <form name="formulario" id="formulario" method="POST">
    '.$inputs.'
    <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
    <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>

    </form>
    </div>

<?php
require "footer.php";
?>
<script type="text/javascript" src="scripts/'.$idtabla.'.js"></script>

';

####-------------------------------------------------SCRIPT------------------------------------------------------#########
$miJs = fopen("../vistas/scripts/".$idtabla.".js", "w") or die("No se puede abrir/crear el archivo!");

$js='

var tabla;

function init() {
    console.log("entra al js");
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $("#imagenmuestra").hide();
}

function limpiar() {
  '.$limpiarJS.'
}

function mostrarform(flag) {
  limpiar();
  if (flag) {
      $("#listadoregistros").hide();
      $("#formularioregistros").show();
      $("#btnGuardar").prop("disabled", false);
      $("#btnagregar").hide();
  } else {
      $("#listadoregistros").show();
      $("#formularioregistros").hide();
      $("#btnagregar").show();
  }
}

function cancelarform() {
  limpiar();
  mostrarform(false);
}

function listar() {
  tabla = $("#tbllistado").dataTable({
      "aProcessing": true, 
      "aServerSide": true, 
      dom: "Bfrtip", 
      buttons: [{
              extend: "pdfHtml5",
              title: "'.ucwords($idtabla).'"
          },
          "copyHtml5",
          "excelHtml5",
          "csvHtml5"
      ],
      "ajax": {
          url: "../ajax/'.$idtabla.'.php?op=listar",
          type: "get",
          dataType: "json",
          error: function(e) {
              console.log(e.responseText);
          }
      },
      "bDestroy": true,
      "iDisplayLength": 20, 
      "order": [
              [0, "desc"]
          ]
  }).DataTable();
}

function guardaryeditar(e) {
  e.preventDefault();
  $("#btnGuardar").prop("disabled", true);
  var formData = new FormData($("#formulario")[0]);
  $.ajax({
      url: "../ajax/'.$idtabla.'.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(datos) {
          if (datos) {
              swal("GUARDADO", "Sus datos han sido guardado", "success");
              mostrarform(false);
              tabla.ajax.reload();
          } else {
              swal("ERROR", "Revise los datos", "error");
              mostrarform(false);
              tabla.ajax.reload();
          }
      }
  });
  limpiar();
}

function mostrar('.$idprincipal.') {
  $.post("../ajax/'.$idtabla.'.php?op=mostrar", { '.$idprincipal.': '.$idprincipal.' }, function(data, status) {
      data = JSON.parse(data);
      mostrarform(true);
    '.$mostrarJS.'
  });
}

function desactivar('.$idprincipal.') {
  swal({
          title: "Desactivar!",
          text: "¿Está Seguro de desactivar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/'.$idtabla.'.php?op=desactivar", { '.$idprincipal.': '.$idprincipal.' }, function(e) {
                  if (e) {
                      swal("Desactivado", "Sus datos han sido Desactivados", "success");
                      mostrarform(false);
                      tabla.ajax.reload();
                  } else {
                      swal("ERROR", "Revise los datos", "error");
                      mostrarform(false);
                      tabla.ajax.reload();
                  }
              });
          } else {
          }
      });
}

function activar('.$idprincipal.') {
  swal({
          title: "Activar!",
          text: "¿Está Seguro de activar?",
          icon: "warning",
          buttons: true,
          dangerMode: true,
      })
      .then((willDelete) => {
          if (willDelete) {
              $.post("../ajax/'.$idtabla.'.php?op=activar", { '.$idprincipal.': '.$idprincipal.' }, function(e) {
                  if (e) {
                      swal("Activado", "Sus datos han sido Desactivados", "success");
                      mostrarform(false);
                      tabla.ajax.reload();
                  } else {
                      swal("ERROR", "Revise los datos", "error");
                      mostrarform(false);
                      tabla.ajax.reload();
                  }
              });
          } else {}
      });
}
init();

';


fwrite($miModelo, $modelo);
fclose($miModelo);
####---------------------##
fwrite($miAjax, $ajax);
fclose($miAjax);
####---------------------##
fwrite($miVista, $vista);
fclose($miVista);
####---------------------##
fwrite($miJs, $js);
fclose($miJs);


echo $modelo;
    break;
}
?>
