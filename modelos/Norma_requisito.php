
<?php
    require "../config/Conexion.php";
    
    Class Norma_requisito
    {
      public function _construct(){
    
      }
    
      public function insertar($norma,$descripcion_requisito){
        $sql="INSERT INTO norma_requisito (norma,descripcion_requisito)
         VALUES ('$norma','$descripcion_requisito')";
        return ejecutarConsulta($sql);
      }

      public function editar($idnorma_requisito,$norma,$descripcion_requisito){
        $sql="UPDATE norma_requisito SET 
        norma='$norma',descripcion_requisito='$descripcion_requisito'
         WHERE idnorma_requisito= '$idnorma_requisito'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idnorma_requisito){
        $sql="UPDATE norma_requisito SET estado='0'  WHERE idnorma_requisito= '$idnorma_requisito' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idnorma_requisito){
        $sql="UPDATE norma_requisito SET estado='1'  WHERE idnorma_requisito= '$idnorma_requisito' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idnorma_requisito){
        $sql="SELECT * FROM norma_requisito WHERE idnorma_requisito= '$idnorma_requisito' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM norma_requisito";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM norma_requisito where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>