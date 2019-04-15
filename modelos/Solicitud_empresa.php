
<?php
    require "../config/Conexion.php";
    
    Class Solicitud_empresa
    {
      public function _construct(){
    
      }

      public function insertar(  $numero_solicitud,  $numero_orden_trabajo_solicitud,  $fecha_solicitud, $tipo_cliente_solicitud,  $observaciones, $forma_de_pago, $fecha_estimada_solicitud, $usuario_idusuario, $empresa_idempresa,  $total_solicitud,
      $subtotal,$iva,$servicios_idservicios, $descripcion_solicitud_ensayo, $marca_solicitud_ensayo, $cantidad, $precio, $id_delegado){
        $sql="INSERT INTO `solicitud_empresa`(
        `numero_solicitud`, 
        `numero_orden_trabajo_solicitud`, 
        `fecha_solicitud`, 
        `tipo_cliente_solicitud`, 
        `observaciones`, 
        `forma_de_pago`,
        `fecha_estimada_solicitud`,
        `usuario_idusuario`, 
        `empresa_idempresa`,
        `total_solicitud`,
        subtotal,
        iva) 
        VALUES ( 
        '$numero_solicitud',
        '$numero_orden_trabajo_solicitud', 
        '$fecha_solicitud', 
        '$tipo_cliente_solicitud',  
        '$observaciones', 
        '$forma_de_pago',  
        '$fecha_estimada_solicitud',  
        '$usuario_idusuario',  
        '$empresa_idempresa',  
        '$total_solicitud',    
        '$subtotal',  
        '$iva')";

        $solicitud_idsolicitud=ejecutarConsulta_retornarID($sql);
        $num_elementos=0;
        $sw=true;
        while ($num_elementos < count($servicios_idservicios)) {
          $sql_detalle=sprintf("INSERT INTO `solicitud_ensayo_empresa`( 
          `descripcion_solicitud_ensayo`, 
          `marca_solicitud_ensayo`, 
          `cantidad`, 
          `precio`, 
          `servicios_idservicios`, 
          `solicitud_empresa_idsolicitud`) 
          VALUES ('%s','%s','%s','%s','%s','%s')" ,
          $descripcion_solicitud_ensayo[$num_elementos],
          $marca_solicitud_ensayo[$num_elementos],
          $cantidad[$num_elementos],
          $precio[$num_elementos],
          $servicios_idservicios[$num_elementos],
          $solicitud_idsolicitud);
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        $sqlDelegado="INSERT INTO `delagar_solicitud` (`solicitud_empresa_idsolicitud_empresa`, `usuario_idusuario`) 
        VALUES ('$solicitud_empresa_idsolicitud_empresa','$id_delegado')";
        ejecutarConsulta($sqlDelegado);


        return $solicitud_idsolicitud;
      }

      // public function editar($idsolicitud,$numero_solicitud,$numero_orden_trabajo_solicitud,$fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,$total_solicitud){
      //   $sql="UPDATE solicitud SET 
      //   numero_solicitud='$numero_solicitud',numero_orden_trabajo_solicitud='$numero_orden_trabajo_solicitud',fecha_solicitud='$fecha_solicitud',tipo_cliente_solicitud='$tipo_cliente_solicitud',observaciones='$observaciones',forma_de_pago='$forma_de_pago',fecha_estimada_solicitud='$fecha_estimada_solicitud',usuario_idusuario='$usuario_idusuario',cliente_idcliente='$cliente_idcliente',total_solicitud='$total_solicitud'
      //    WHERE idsolicitud= '$idsolicitud'";
      //   return ejecutarConsulta($sql);
      // }

       public function desactivar($idsolicitud_empresa){
        $sql="UPDATE solicitud_empresa SET estado='0'  WHERE idsolicitud_empresa= '$idsolicitud_empresa' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idsolicitud_empresa){
        $sql="UPDATE solicitud_empresa SET estado='1'  WHERE idsolicitud_empresa= '$idsolicitud_empresa' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idsolicitud_empresa){
        $sql="SELECT * FROM solicitud_empresa WHERE idsolicitud_empresa= '$idsolicitud_empresa' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT * FROM solicitud_empresa";
        return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM solicitud_empresa where estado=1";
        return ejecutarConsulta($sql);
        }

        public function selectDelegado(){
          $sql="SELECT * FROM usuario where estado=1";
          return ejecutarConsulta($sql);
          }

        

        public function listarDetalles($id){
          $sql="SELECT 
          `servicios`.`nombre`,
           solicitud_ensayo_empresa.*,
          `solicitud_empresa`.`total_solicitud`,
          `solicitud_empresa`.`subtotal`,
          `solicitud_empresa`.`iva`
        FROM
          `solicitud_ensayo_empresa`
          INNER JOIN `solicitud_empresa` ON (`solicitud_ensayo_empresa`.`solicitud_empresa_idsolicitud` = `solicitud_empresa`.`idsolicitud_empresa`)
          INNER JOIN `servicios` ON (`solicitud_ensayo_empresa`.`servicios_idservicios` = `servicios`.`idservicios`)
         WHERE solicitud_ensayo_empresa.solicitud_empresa_idsolicitud='$id'";
          return ejecutarConsulta($sql);
          }
 
    }
?>