
<?php
    require "../config/Conexion.php";
    
    Class Usuario
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre_usuario,$cedula_usuario,$telefono_usuario,$ciudad_usuario,$direccion_usuario,$email_usuario,$tipo_usuario,$clave_usuario,$imagen){
        $sql="INSERT INTO usuario (nombre_usuario,cedula_usuario,telefono_usuario,ciudad_usuario,direccion_usuario,email_usuario,tipo_usuario,clave_usuario,imagen)
         VALUES ('$nombre_usuario','$cedula_usuario','$telefono_usuario','$ciudad_usuario','$direccion_usuario','$email_usuario','$tipo_usuario','$clave_usuario','$imagen')";
        return ejecutarConsulta($sql);
      }

      public function editar($idusuario,$nombre_usuario,$cedula_usuario,$telefono_usuario,$ciudad_usuario,$direccion_usuario,$email_usuario,$tipo_usuario,$clave_usuario,$imagen){
        $sql="UPDATE usuario SET 
        nombre_usuario='$nombre_usuario',cedula_usuario='$cedula_usuario',telefono_usuario='$telefono_usuario',ciudad_usuario='$ciudad_usuario',direccion_usuario='$direccion_usuario',email_usuario='$email_usuario',tipo_usuario='$tipo_usuario',clave_usuario='$clave_usuario',imagen='$imagen'
         WHERE idusuario= '$idusuario'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idusuario){
        $sql="UPDATE usuario SET estado='0'  WHERE idusuario= '$idusuario' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idusuario){
        $sql="UPDATE usuario SET estado='1'  WHERE idusuario= '$idusuario' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idusuario){
        $sql="SELECT * FROM usuario WHERE idusuario= '$idusuario' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM usuario";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM usuario where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>