
<?php
    require "../config/Conexion.php";
    
    Class Precio_muestra
    {
      public function _construct(){
    
      }
    
      public function insertar($precio){
        $sql="INSERT INTO precio_muestra (precio)
         VALUES ('$precio')";
        return ejecutarConsulta($sql);
      }

      public function editar($idprecio_muestra,$precio){
        $sql="UPDATE precio_muestra SET 
        precio='$precio'
         WHERE idprecio_muestra= '$idprecio_muestra'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idprecio_muestra){
        $sql="UPDATE precio_muestra SET estado='0'  WHERE idprecio_muestra= '$idprecio_muestra' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idprecio_muestra){
        $sql="UPDATE precio_muestra SET estado='1'  WHERE idprecio_muestra= '$idprecio_muestra' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idprecio_muestra){
        $sql="SELECT * FROM precio_muestra WHERE idprecio_muestra= '$idprecio_muestra' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM precio_muestra";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM precio_muestra where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>