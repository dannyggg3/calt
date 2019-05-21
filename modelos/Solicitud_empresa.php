
<?php
    require "../config/Conexion.php";
    
    Class Solicitud_empresa
    {
      public function _construct(){
    
      }

      public function insertar(  $numero_solicitud,  $numero_orden_trabajo_solicitud,  
      $fecha_solicitud, $tipo_cliente_solicitud,  $observaciones, $observaciones_cliente,
      $forma_de_pago, $fecha_estimada_solicitud, $usuario_idusuario, $empresa_idempresa,  
      $total_solicitud, $subtotal,$iva,$id_delegado,$servicios_idservicios, 
      $descripcion_solicitud_ensayo, $marca_solicitud_ensayo, $cantidad, $precio, $cantidad_muestra){
        $sql="INSERT INTO `solicitud_empresa`(
        `numero_solicitud`, 
        `numero_orden_trabajo_solicitud`, 
        `fecha_solicitud`, 
        `tipo_cliente_solicitud`, 
        `observaciones`, 
         observaciones_cliente,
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
        '$observaciones_cliente',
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
          `cantidad_muestra`, 
          `precio`, 
          `servicios_idservicios`, 
          `solicitud_empresa_idsolicitud`) 
          VALUES ('%s','%s','%s','%s','%s','%s','%s')" ,
          $descripcion_solicitud_ensayo[$num_elementos],
          $marca_solicitud_ensayo[$num_elementos],
          $cantidad[$num_elementos],
          $cantidad_muestra[$num_elementos],
          $precio[$num_elementos],
          $servicios_idservicios[$num_elementos],
          $solicitud_idsolicitud);
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        $sqlDelegado="INSERT INTO `delagar_solicitud`(`usuario_idusuario`, `solicitud_empresa_idsolicitud_empresa`)
         VALUES ('$id_delegado','$solicitud_idsolicitud')";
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

        public function cabeceraSolicitud($idsolicitud_empresa)
        {
          $sql="SELECT 
          `solicitud_empresa`.`numero_solicitud`,
          `solicitud_empresa`.`numero_orden_trabajo_solicitud`,
          `solicitud_empresa`.`fecha_solicitud`,
          `empresa`.`nombre_empresa`,
          `solicitud_empresa`.`idsolicitud_empresa`,
          `solicitud_empresa`.`tipo_cliente_solicitud`,
          `solicitud_empresa`.`observaciones`,
          `solicitud_empresa`.`observaciones_cliente`,
          `solicitud_empresa`.`forma_de_pago`,
          `solicitud_empresa`.`fecha_estimada_solicitud`,
          `solicitud_empresa`.`usuario_idusuario`,
          `solicitud_empresa`.`empresa_idempresa`,
          `solicitud_empresa`.`total_solicitud`,
          `solicitud_empresa`.`subtotal`,
          `solicitud_empresa`.`iva`,
          `usuario`.`nombre_usuario`,
          `usuario`.`cedula_usuario`,
          `empresa`.`ruc_empresa`,
          `empresa`.`codigo_empresa`,
          `empresa`.`email_empresa`,
          `empresa`.`telefono_empresa`,
          `empresa`.`direccion_empresa`,
          `empresa`.`ciudad_empresa`,
          `empresa`.`idempresa`,
          `usuario`.`idusuario`,
          `usuario`.`telefono_usuario`,
          `usuario`.`celular_usuario`,
          `usuario`.`direccion_usuario`,
          `usuario`.`email_usuario`,
          `usuario`.`login_usuario`,
          `usuario`.`cargo_usuario`,
          `usuario`.`clave_usuario`,
          `usuario`.`imagen_usuario`
        FROM
          `solicitud_empresa`
          INNER JOIN `empresa` ON (`solicitud_empresa`.`empresa_idempresa` = `empresa`.`idempresa`)
          INNER JOIN `usuario` ON (`solicitud_empresa`.`usuario_idusuario` = `usuario`.`idusuario`)
          WHERE `solicitud_empresa`.`idsolicitud_empresa` = '$idsolicitud_empresa'
        ";
         return ejecutarConsulta($sql);
        }

        public function select_delegado($idsolicitud_empresa){
          $sql="SELECT 
          `usuario`.`nombre_usuario`,
          `solicitud_empresa`.`idsolicitud_empresa`,
          `delagar_solicitud`.`iddelagar_solicitud`
        FROM
          `delagar_solicitud`
          INNER JOIN `solicitud_empresa` ON (`delagar_solicitud`.`solicitud_empresa_idsolicitud_empresa` = `solicitud_empresa`.`idsolicitud_empresa`)
          INNER JOIN `usuario` ON (`delagar_solicitud`.`usuario_idusuario` = `usuario`.`idusuario`)
          WHERE `solicitud_empresa`.`idsolicitud_empresa` = '$idsolicitud_empresa'
        ";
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