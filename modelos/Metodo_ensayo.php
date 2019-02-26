
<?php
    require "../config/Conexion.php";
    
    Class Metodo_ensayo
    {
      public function _construct(){
    
      }
    
      public function insertar($metodo,$descripcion_ensayo){
        $sql="INSERT INTO metodo_ensayo (metodo,descripcion_ensayo)
         VALUES ('$metodo','$descripcion_ensayo')";
        return ejecutarConsulta($sql);
      }

      public function editar($idmetodo_ensayo,$metodo,$descripcion_ensayo){
        $sql="UPDATE metodo_ensayo SET 
        metodo='$metodo',descripcion_ensayo='$descripcion_ensayo'
         WHERE idmetodo_ensayo= '$idmetodo_ensayo'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idmetodo_ensayo){
        $sql="UPDATE metodo_ensayo SET estado='0'  WHERE idmetodo_ensayo= '$idmetodo_ensayo' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idmetodo_ensayo){
        $sql="UPDATE metodo_ensayo SET estado='1'  WHERE idmetodo_ensayo= '$idmetodo_ensayo' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idmetodo_ensayo){
        $sql="SELECT * FROM metodo_ensayo WHERE idmetodo_ensayo= '$idmetodo_ensayo' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM metodo_ensayo";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM metodo_ensayo where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>