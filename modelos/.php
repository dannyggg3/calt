
<?php
    require "../config/Conexion.php";
    
    Class 
    {
      public function _construct(){
    
      }
    
      public function insertar(){
        $sql="INSERT INTO  ()
         VALUES ()";
        return ejecutarConsulta($sql);
      }

      public function editar($,){
        $sql="UPDATE  SET 
        
         WHERE = '$'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($){
        $sql="UPDATE  SET estado='0'  WHERE = '$' ";
        return ejecutarConsulta($sql);
        }

        public function activar($){
        $sql="UPDATE  SET estado='1'  WHERE = '$' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($){
        $sql="SELECT * FROM  WHERE = '$' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM ";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM  where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>