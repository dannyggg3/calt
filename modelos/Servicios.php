
<?php
    require "../config/Conexion.php";
    
    Class Servicios
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra){
        $sql="INSERT INTO servicios (nombre,laboratorio_idlaboratorio,unidad_idunidad,tiempo_entrega_idtiempo_entrega,precio_muestra_idprecio_muestra,tipo_muestra_idtipo_muestra)
         VALUES ('$nombre','$laboratorio_idlaboratorio','$unidad_idunidad','$tiempo_entrega_idtiempo_entrega','$precio_muestra_idprecio_muestra','$tipo_muestra_idtipo_muestra')";
        return ejecutarConsulta($sql);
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