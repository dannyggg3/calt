
<?php
    require "../config/Conexion.php";
    
    Class Unidad
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre_unidad){
        $sql="INSERT INTO unidad (nombre_unidad)
         VALUES ('$nombre_unidad')";
        return ejecutarConsulta($sql);
      }

      public function editar($idunidad,$nombre_unidad){
        $sql="UPDATE unidad SET 
        nombre_unidad='$nombre_unidad'
         WHERE idunidad= '$idunidad'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idunidad){
        $sql="UPDATE unidad SET estado='0'  WHERE idunidad= '$idunidad' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idunidad){
        $sql="UPDATE unidad SET estado='1'  WHERE idunidad= '$idunidad' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idunidad){
        $sql="SELECT * FROM unidad WHERE idunidad= '$idunidad' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM unidad";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM unidad where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>