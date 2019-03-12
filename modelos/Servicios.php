
<?php
    require "../config/Conexion.php";
    
    Class Servicios
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra,$idmetodo_ensayo,$idnorma_requisito){
        $sql="INSERT INTO servicios (nombre,laboratorio_idlaboratorio,unidad_idunidad,tiempo_entrega_idtiempo_entrega,precio_muestra_idprecio_muestra,tipo_muestra_idtipo_muestra)
         VALUES ('$nombre','$laboratorio_idlaboratorio','$unidad_idunidad','$tiempo_entrega_idtiempo_entrega','$precio_muestra_idprecio_muestra','$tipo_muestra_idtipo_muestra')";
        
        $idservicios=ejecutarConsulta_retornarID($sql);
        $num_elementos=0;
        $sw=true;
    
        while ($num_elementos < count($idmetodo_ensayo)) {
          $metodo_ensayo_idmetodo_ensayo=$idmetodo_ensayo[$num_elementos];
          $sql_detalle="INSERT INTO `servicios_metodo_ensayo`(`servicios_idservicios`, `metodo_ensayo_idmetodo_ensayo`) 
          VALUES ('$idservicios','$metodo_ensayo_idmetodo_ensayo')";
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        $num_elementos=0;

        while ($num_elementos < count($idnorma_requisito)) {
          $norma_requisito_idnorma_requisito=$idnorma_requisito[$num_elementos];
          $sql_detalle="INSERT INTO `servicios_norma_requisito`(`norma_requisito_idnorma_requisito`, `servicios_idservicios`)
           VALUES ('$norma_requisito_idnorma_requisito','$idservicios')";
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        return $sw;

      }

      public function editar($idservicios,$nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra){
        $sql="UPDATE servicios SET 
        nombre='$nombre',laboratorio_idlaboratorio='$laboratorio_idlaboratorio',unidad_idunidad='$unidad_idunidad',tiempo_entrega_idtiempo_entrega='$tiempo_entrega_idtiempo_entrega',precio_muestra_idprecio_muestra='$precio_muestra_idprecio_muestra',tipo_muestra_idtipo_muestra='$tipo_muestra_idtipo_muestra'
         WHERE idservicios= '$idservicios'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idservicios){
        $sql="UPDATE servicios SET estado='0'  WHERE idservicios= '$idservicios' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idservicios){
        $sql="UPDATE servicios SET estado='1'  WHERE idservicios= '$idservicios' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idservicios){
        $sql="SELECT * FROM servicios WHERE idservicios= '$idservicios' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM servicios";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM servicios where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>