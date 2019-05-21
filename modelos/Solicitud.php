
<?php
    require "../config/Conexion.php";
    
    Class Solicitud
    {
      public function _construct(){
    
      }

      public function insertar($numero_solicitud,$numero_orden_trabajo_solicitud,
      $fecha_solicitud,$tipo_cliente_solicitud,$observaciones,$observaciones_cliente,
      $forma_de_pago,$fecha_estimada_solicitud,$usuario_idusuario,$cliente_idcliente,
      $total_solicitud,$subtotal,$iva,$id_delegado,$servicios_idservicios, 
      $descripcion_solicitud_ensayo, $marca_solicitud_ensayo, $cantidad, $precio,$cantidad_muestra){
        $sql="INSERT INTO solicitud (numero_solicitud,numero_orden_trabajo_solicitud,fecha_solicitud,tipo_cliente_solicitud,observaciones,observaciones_cliente,forma_de_pago,fecha_estimada_solicitud,usuario_idusuario,cliente_idcliente,total_solicitud,subtotal,iva)
         VALUES ('$numero_solicitud','$numero_orden_trabajo_solicitud','$fecha_solicitud','$tipo_cliente_solicitud','$observaciones','$observaciones_cliente','$forma_de_pago','$fecha_estimada_solicitud','$usuario_idusuario','$cliente_idcliente','$total_solicitud','$subtotal','$iva')";
          
        $solicitud_idsolicitud=ejecutarConsulta_retornarID($sql);

        $num_elementos=0;
        $sw=true;
        while ($num_elementos < count($servicios_idservicios)) {
          $sql_detalle=sprintf("INSERT INTO `solicitud_ensayo`( `descripcion_solicitud_ensayo`, `marca_solicitud_ensayo`,cantidad_muestra, `cantidad`, `precio`, `solicitud_idsolicitud`, `servicios_idservicios`) 
          VALUES ('%s','%s','%s','%s','%s','%s','%s')",
          $descripcion_solicitud_ensayo[$num_elementos],
          $marca_solicitud_ensayo[$num_elementos],
          $cantidad_muestra[$num_elementos],
          $cantidad[$num_elementos],
          $precio[$num_elementos],
          $solicitud_idsolicitud,
          $servicios_idservicios[$num_elementos]);
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        $sqlDelegado="INSERT INTO `delagar_solicitud`(`usuario_idusuario`, `solicitud_idsolicitud`)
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

        public function cabeceraSolicitud($idsolicitud){
          $sql="SELECT 
          `usuario`.`idusuario`,
          `usuario`.`nombre_usuario`,
          `usuario`.`cedula_usuario`,
          `usuario`.`telefono_usuario`,
          `usuario`.`celular_usuario`,
          `usuario`.`direccion_usuario`,
          `usuario`.`email_usuario`,
          `usuario`.`login_usuario`,
          `usuario`.`cargo_usuario`,
          `usuario`.`clave_usuario`,
          `usuario`.`imagen_usuario`,
          `cliente`.`idcliente`,
          `cliente`.`cedula_cliente`,
          `cliente`.`codigo_cliente`,
          `cliente`.`nombre_cliente`,
          `cliente`.`telefono_cliente`,
          `cliente`.`ciudad_cliente`,
          `cliente`.`direccion_cliente`,
          `cliente`.`cargo_cliente`,
          `cliente`.`email_cliente`,
          `solicitud`.`idsolicitud`,
          `solicitud`.`numero_solicitud`,
          `solicitud`.`numero_orden_trabajo_solicitud`,
          `solicitud`.`fecha_solicitud`,
          `solicitud`.`tipo_cliente_solicitud`,
          `solicitud`.`observaciones`,
          `solicitud`.`observaciones_cliente`,
          `solicitud`.`forma_de_pago`,
          `solicitud`.`fecha_estimada_solicitud`,
          `solicitud`.`usuario_idusuario`,
          `solicitud`.`cliente_idcliente`,
          `solicitud`.`total_solicitud`,
          `solicitud`.`subtotal`,
          `solicitud`.`iva`
        FROM
          `solicitud`
          INNER JOIN `cliente` ON (`solicitud`.`cliente_idcliente` = `cliente`.`idcliente`)
          INNER JOIN `usuario` ON (`solicitud`.`usuario_idusuario` = `usuario`.`idusuario`)
          WHERE `solicitud`.`idsolicitud` = '$idsolicitud'
        ";
          return ejecutarConsulta($sql);
          }

          public function select_delegado($idsolicitud){
            $sql="SELECT 
            `usuario`.`nombre_usuario`,
            `delagar_solicitud`.`iddelagar_solicitud`,
            `solicitud`.`idsolicitud`
          FROM
            `delagar_solicitud`
            INNER JOIN `solicitud` ON (`delagar_solicitud`.`solicitud_idsolicitud` = `solicitud`.`idsolicitud`)
            INNER JOIN `usuario` ON (`delagar_solicitud`.`usuario_idusuario` = `usuario`.`idusuario`)
            WHERE `solicitud`.`idsolicitud` = '$idsolicitud'
          ";
            return ejecutarConsulta($sql);
            }

        public function listarDetalles($id){
          $sql="SELECT solicitud_ensayo.*,servicios.nombre,solicitud.total_solicitud,solicitud.subtotal,solicitud.iva FROM `solicitud_ensayo`
          INNER JOIN servicios ON servicios.idservicios=solicitud_ensayo.servicios_idservicios
          INNER JOIN solicitud ON solicitud.idsolicitud=solicitud_ensayo.solicitud_idsolicitud WHERE solicitud_ensayo.solicitud_idsolicitud='$id'";
          return ejecutarConsulta($sql);
          }
 
    }
?>