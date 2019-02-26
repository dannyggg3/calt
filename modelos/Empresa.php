
<?php
    require "../config/Conexion.php";
    
    Class Empresa
    {
      public function _construct(){
    
      }
    
      public function insertar($ruc_empresa,$codigo_empresa,$nombre_empresa,$ciudad_empresa,$direccion_empresa,$telefono_empresa,$email_empresa){
        $sql="INSERT INTO empresa (ruc_empresa,codigo_empresa,nombre_empresa,ciudad_empresa,direccion_empresa,telefono_empresa,email_empresa)
         VALUES ('$ruc_empresa','$codigo_empresa','$nombre_empresa','$ciudad_empresa','$direccion_empresa','$telefono_empresa','$email_empresa')";
        return ejecutarConsulta($sql);
      }

      public function editar($idempresa,$ruc_empresa,$codigo_empresa,$nombre_empresa,$ciudad_empresa,$direccion_empresa,$telefono_empresa,$email_empresa){
        $sql="UPDATE empresa SET 
        ruc_empresa='$ruc_empresa',codigo_empresa='$codigo_empresa',nombre_empresa='$nombre_empresa',ciudad_empresa='$ciudad_empresa',direccion_empresa='$direccion_empresa',telefono_empresa='$telefono_empresa',email_empresa='$email_empresa'
         WHERE idempresa= '$idempresa'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idempresa){
        $sql="UPDATE empresa SET estado='0'  WHERE idempresa= '$idempresa' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idempresa){
        $sql="UPDATE empresa SET estado='1'  WHERE idempresa= '$idempresa' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idempresa){
        $sql="SELECT * FROM empresa WHERE idempresa= '$idempresa' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM empresa";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM empresa where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>