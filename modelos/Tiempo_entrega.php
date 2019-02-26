
<?php
    require "../config/Conexion.php";
    
    Class Tiempo_entrega
    {
      public function _construct(){
    
      }
    
      public function insertar($tiempo){
        $sql="INSERT INTO tiempo_entrega (tiempo)
         VALUES ('$tiempo')";
        return ejecutarConsulta($sql);
      }

      public function editar($idtiempo_entrega,$tiempo){
        $sql="UPDATE tiempo_entrega SET 
        tiempo='$tiempo'
         WHERE idtiempo_entrega= '$idtiempo_entrega'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idtiempo_entrega){
        $sql="UPDATE tiempo_entrega SET estado='0'  WHERE idtiempo_entrega= '$idtiempo_entrega' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idtiempo_entrega){
        $sql="UPDATE tiempo_entrega SET estado='1'  WHERE idtiempo_entrega= '$idtiempo_entrega' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idtiempo_entrega){
        $sql="SELECT * FROM tiempo_entrega WHERE idtiempo_entrega= '$idtiempo_entrega' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM tiempo_entrega";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM tiempo_entrega where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>