
<?php
    require "../config/Conexion.php";
    
    Class Solicitud
    {
      public function _construct(){
    
      }
    
      public function insertar($numero_solicitud,$numero_orden_trabajo_solicitud,$fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,$total_solicitud){
        $sql="INSERT INTO solicitud (numero_solicitud,numero_orden_trabajo_solicitud,fecha_solicitud,tipo_cliente_solicitud,observaciones,forma_de_pago,fecha_estimada_solicitud,usuario_idusuario,cliente_idcliente,total_solicitud)
         VALUES ('$numero_solicitud','$numero_orden_trabajo_solicitud','$fecha_solicitud','$tipo_cliente_solicitud','$observaciones','$forma_de_pago','$fecha_estimada_solicitud','$usuario_idusuario','$cliente_idcliente','$total_solicitud')";
        return ejecutarConsulta($sql);
      }

      public function editar($idsolicitud,$numero_solicitud,$numero_orden_trabajo_solicitud,$fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,$total_solicitud){
        $sql="UPDATE solicitud SET 
        numero_solicitud='$numero_solicitud',numero_orden_trabajo_solicitud='$numero_orden_trabajo_solicitud',fecha_solicitud='$fecha_solicitud',tipo_cliente_solicitud='$tipo_cliente_solicitud',observaciones='$observaciones',forma_de_pago='$forma_de_pago',fecha_estimada_solicitud='$fecha_estimada_solicitud',usuario_idusuario='$usuario_idusuario',cliente_idcliente='$cliente_idcliente',total_solicitud='$total_solicitud'
         WHERE idsolicitud= '$idsolicitud'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idsolicitud){
        $sql="UPDATE solicitud SET estado='0'  WHERE idsolicitud= '$idsolicitud' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idsolicitud){
        $sql="UPDATE solicitud SET estado='1'  WHERE idsolicitud= '$idsolicitud' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idsolicitud){
        $sql="SELECT * FROM solicitud WHERE idsolicitud= '$idsolicitud' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM solicitud";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM solicitud where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>