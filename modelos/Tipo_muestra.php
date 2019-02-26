
<?php
    require "../config/Conexion.php";
    
    Class Tipo_muestra
    {
      public function _construct(){
    
      }
    
      public function insertar($tipo){
        $sql="INSERT INTO tipo_muestra (tipo)
         VALUES ('$tipo')";
        return ejecutarConsulta($sql);
      }

      public function editar($idtipo_muestra,$tipo){
        $sql="UPDATE tipo_muestra SET 
        tipo='$tipo'
         WHERE idtipo_muestra= '$idtipo_muestra'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idtipo_muestra){
        $sql="UPDATE tipo_muestra SET estado='0'  WHERE idtipo_muestra= '$idtipo_muestra' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idtipo_muestra){
        $sql="UPDATE tipo_muestra SET estado='1'  WHERE idtipo_muestra= '$idtipo_muestra' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idtipo_muestra){
        $sql="SELECT * FROM tipo_muestra WHERE idtipo_muestra= '$idtipo_muestra' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM tipo_muestra";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM tipo_muestra where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>