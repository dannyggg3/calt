
<?php
    require "../config/Conexion.php";
    
    Class Alumnos
    {
      public function _construct(){
    
      }
    
      public function insertar($cedula,$nombre,$direccion,$telefono,$imagen){
        $sql="INSERT INTO alumnos (cedula,nombre,direccion,telefono,imagen)
         VALUES ('$cedula','$nombre','$direccion','$telefono','$imagen')";
        return ejecutarConsulta($sql);
      }

      public function editar($idalumno,$cedula,$nombre,$direccion,$telefono,$imagen){
        $sql="UPDATE alumnos SET 
        cedula='$cedula',nombre='$nombre',direccion='$direccion',telefono='$telefono',imagen='$imagen'
         WHERE idalumno= '$idalumno'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idalumno){
        $sql="UPDATE alumnos SET estado='0'  WHERE idalumno= '$idalumno' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idalumno){
        $sql="UPDATE alumnos SET estado='1'  WHERE idalumno= '$idalumno' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idalumno){
        $sql="SELECT * FROM alumnos WHERE idalumno= '$idalumno' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM alumnos";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM alumnos where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>