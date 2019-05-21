
<?php
    require "../config/Conexion.php";
    
    Class Delagar_solicitud
    {
      public function _construct(){
    
      }
    
      public function insertar($usuario_idusuario,$solicitud_idsolicitud,$solicitud_empresa_idsolicitud_empresa){
        $sql="INSERT INTO delagar_solicitud (usuario_idusuario,solicitud_idsolicitud,solicitud_empresa_idsolicitud_empresa)
         VALUES ('$usuario_idusuario','$solicitud_idsolicitud','$solicitud_empresa_idsolicitud_empresa')";
        return ejecutarConsulta($sql);
      }

      public function editar($iddelagar_solicitud,$usuario_idusuario){
        $sql="UPDATE delagar_solicitud SET 
        usuario_idusuario='$usuario_idusuario'
         WHERE iddelagar_solicitud= '$iddelagar_solicitud'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($iddelagar_solicitud){
        $sql="UPDATE delagar_solicitud SET estado='0'  WHERE iddelagar_solicitud= '$iddelagar_solicitud' ";
        return ejecutarConsulta($sql);
        }

        public function activar($iddelagar_solicitud){
        $sql="UPDATE delagar_solicitud SET estado='1'  WHERE iddelagar_solicitud= '$iddelagar_solicitud' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($iddelagar_solicitud){
        $sql="SELECT * FROM delagar_solicitud WHERE iddelagar_solicitud= '$iddelagar_solicitud' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT 
        `delagar_solicitud`.`iddelagar_solicitud`,
        `cliente`.`nombre_cliente`,
        `usuario`.`nombre_usuario`,
        `solicitud`.`numero_solicitud`,
        `solicitud`.`numero_orden_trabajo_solicitud`,
        `solicitud`.`fecha_solicitud`
      FROM
        `delagar_solicitud`
        INNER JOIN `solicitud` ON (`delagar_solicitud`.`solicitud_idsolicitud` = `solicitud`.`idsolicitud`)
        INNER JOIN `cliente` ON (`solicitud`.`cliente_idcliente` = `cliente`.`idcliente`)
        INNER JOIN `usuario` ON (`delagar_solicitud`.`usuario_idusuario` = `usuario`.`idusuario`)
      ";
        return ejecutarConsulta($sql);
        }

        public function listar_empresa(){
          $sql="SELECT 
          `delagar_solicitud`.`iddelagar_solicitud`,
          `usuario`.`nombre_usuario`,
          `solicitud_empresa`.`numero_solicitud`,
          `solicitud_empresa`.`numero_orden_trabajo_solicitud`,
          `solicitud_empresa`.`fecha_solicitud`,
          `empresa`.`nombre_empresa`
        FROM
          `delagar_solicitud`
          INNER JOIN `usuario` ON (`delagar_solicitud`.`usuario_idusuario` = `usuario`.`idusuario`)
          INNER JOIN `solicitud_empresa` ON (`delagar_solicitud`.`solicitud_empresa_idsolicitud_empresa` = `solicitud_empresa`.`idsolicitud_empresa`)
          INNER JOIN `empresa` ON (`solicitud_empresa`.`empresa_idempresa` = `empresa`.`idempresa`)
        ";
          return ejecutarConsulta($sql);
          }

        

        public function select(){
        $sql="SELECT * FROM delagar_solicitud where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>