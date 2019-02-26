
<?php
    require "../config/Conexion.php";
    
    Class Laboratorio
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre_laboratorio,$codigo_laboratorio){
        $sql="INSERT INTO laboratorio (nombre_laboratorio,codigo_laboratorio)
         VALUES ('$nombre_laboratorio','$codigo_laboratorio')";
        return ejecutarConsulta($sql);
      }

      public function editar($idlaboratorio,$nombre_laboratorio,$codigo_laboratorio){
        $sql="UPDATE laboratorio SET 
        nombre_laboratorio='$nombre_laboratorio',codigo_laboratorio='$codigo_laboratorio'
         WHERE idlaboratorio= '$idlaboratorio'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idlaboratorio){
        $sql="UPDATE laboratorio SET estado='0'  WHERE idlaboratorio= '$idlaboratorio' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idlaboratorio){
        $sql="UPDATE laboratorio SET estado='1'  WHERE idlaboratorio= '$idlaboratorio' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idlaboratorio){
        $sql="SELECT * FROM laboratorio WHERE idlaboratorio= '$idlaboratorio' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM laboratorio";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM laboratorio where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>