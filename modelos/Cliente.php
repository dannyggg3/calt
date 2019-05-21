
<?php
    require "../config/Conexion.php";
    
    Class Cliente
    {
      public function _construct(){
    
      }
    
      public function insertar($cedula_cliente,$codigo_cliente,$nombre_cliente,$telefono_cliente,$ciudad_cliente,$direccion_cliente,$cargo_cliente,$email_cliente){
        $sql="INSERT INTO cliente (cedula_cliente,codigo_cliente,nombre_cliente,telefono_cliente,ciudad_cliente,direccion_cliente,cargo_cliente,email_cliente)
         VALUES ('$cedula_cliente','$codigo_cliente','$nombre_cliente','$telefono_cliente','$ciudad_cliente','$direccion_cliente','$cargo_cliente','$email_cliente')";
        return ejecutarConsulta($sql);
      }

      public function editar($idcliente,$cedula_cliente,$codigo_cliente,$nombre_cliente,$telefono_cliente,$ciudad_cliente,$direccion_cliente,$cargo_cliente,$email_cliente){
        $sql="UPDATE cliente SET 
        cedula_cliente='$cedula_cliente',codigo_cliente='$codigo_cliente',nombre_cliente='$nombre_cliente',telefono_cliente='$telefono_cliente',ciudad_cliente='$ciudad_cliente',direccion_cliente='$direccion_cliente',cargo_cliente='$cargo_cliente',email_cliente='$email_cliente'
         WHERE idcliente= '$idcliente'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idcliente){
        $sql="UPDATE cliente SET estado='0'  WHERE idcliente= '$idcliente' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idcliente){
        $sql="UPDATE cliente SET estado='1'  WHERE idcliente= '$idcliente' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idcliente){
        $sql="SELECT * FROM cliente WHERE idcliente= '$idcliente' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM cliente";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM cliente where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>