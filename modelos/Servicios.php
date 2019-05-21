
<?php
    require "../config/Conexion.php";
    
    Class Servicios
    {
      public function _construct(){
    
      }
    
      public function insertar($nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra,$idmetodo_ensayo,$idnorma_requisito){
        $sql="INSERT INTO servicios (nombre,laboratorio_idlaboratorio,unidad_idunidad,tiempo_entrega_idtiempo_entrega,precio_muestra_idprecio_muestra,tipo_muestra_idtipo_muestra)
         VALUES ('$nombre','$laboratorio_idlaboratorio','$unidad_idunidad','$tiempo_entrega_idtiempo_entrega','$precio_muestra_idprecio_muestra','$tipo_muestra_idtipo_muestra')";
        
        $idservicios=ejecutarConsulta_retornarID($sql);
        $num_elementos=0;
        $sw=true;
    
        while ($num_elementos < count($idmetodo_ensayo)) {
          $metodo_ensayo_idmetodo_ensayo=$idmetodo_ensayo[$num_elementos];
          $sql_detalle="INSERT INTO `servicios_metodo_ensayo`(`servicios_idservicios`, `metodo_ensayo_idmetodo_ensayo`) 
          VALUES ('$idservicios','$metodo_ensayo_idmetodo_ensayo')";
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        $num_elementos=0;

        while ($num_elementos < count($idnorma_requisito)) {
          $norma_requisito_idnorma_requisito=$idnorma_requisito[$num_elementos];
          $sql_detalle="INSERT INTO `servicios_norma_requisito`(`norma_requisito_idnorma_requisito`, `servicios_idservicios`)
           VALUES ('$norma_requisito_idnorma_requisito','$idservicios')";
          ejecutarConsulta($sql_detalle) or $sw=false;
          $num_elementos=$num_elementos+1;
        }

        return $sw;

      }

      public function editar($idservicios,$nombre,$laboratorio_idlaboratorio,$unidad_idunidad,$tiempo_entrega_idtiempo_entrega,$precio_muestra_idprecio_muestra,$tipo_muestra_idtipo_muestra){
        $sql="UPDATE servicios SET 
        nombre='$nombre',laboratorio_idlaboratorio='$laboratorio_idlaboratorio',unidad_idunidad='$unidad_idunidad',tiempo_entrega_idtiempo_entrega='$tiempo_entrega_idtiempo_entrega',precio_muestra_idprecio_muestra='$precio_muestra_idprecio_muestra',tipo_muestra_idtipo_muestra='$tipo_muestra_idtipo_muestra'
         WHERE idservicios= '$idservicios'";
        return ejecutarConsulta($sql);
      }

       public function desactivar($idservicios){
        $sql="UPDATE servicios SET estado='0'  WHERE idservicios= '$idservicios' ";
        return ejecutarConsulta($sql);
        }

        public function activar($idservicios){
        $sql="UPDATE servicios SET estado='1'  WHERE idservicios= '$idservicios' ";
        return ejecutarConsulta($sql);
        }

        public function mostrar($idservicios){
        $sql="SELECT * FROM servicios WHERE idservicios= '$idservicios' ";
        return ejecutarConsultaSimpleFila($sql);
        }

        public function listar(){
        $sql="SELECT 
        `servicios`.`nombre`,
        `laboratorio`.`nombre_laboratorio`,
        `unidad`.`nombre_unidad`,
        `tiempo_entrega`.`tiempo`,
        `precio_muestra`.`precio`,
        `tipo_muestra`.`tipo`,
        `servicios`.`idservicios`,
        `servicios`.`estado`
      FROM
        `servicios`
        INNER JOIN `laboratorio` ON (`servicios`.`laboratorio_idlaboratorio` = `laboratorio`.`idlaboratorio`)
        INNER JOIN `precio_muestra` ON (`servicios`.`precio_muestra_idprecio_muestra` = `precio_muestra`.`idprecio_muestra`)
        INNER JOIN `tiempo_entrega` ON (`servicios`.`tiempo_entrega_idtiempo_entrega` = `tiempo_entrega`.`idtiempo_entrega`)
        INNER JOIN `tipo_muestra` ON (`servicios`.`tipo_muestra_idtipo_muestra` = `tipo_muestra`.`idtipo_muestra`)
        INNER JOIN `unidad` ON (`servicios`.`unidad_idunidad` = `unidad`.`idunidad`)
      ";
        return ejecutarConsulta($sql);
        }

        public function listarMetodos($idservicios)
        {
          $sql="SELECT 
          `servicios`.`nombre`,
          `servicios`.`idservicios`,
          `metodo_ensayo`.`metodo`,
          `metodo_ensayo`.`descripcion_ensayo`
        FROM
          `servicios_metodo_ensayo`
          INNER JOIN `servicios` ON (`servicios_metodo_ensayo`.`servicios_idservicios` = `servicios`.`idservicios`)
          INNER JOIN `metodo_ensayo` ON (`servicios_metodo_ensayo`.`metodo_ensayo_idmetodo_ensayo` = `metodo_ensayo`.`idmetodo_ensayo`)
        WHERE servicios.idservicios='$idservicios'";
         return ejecutarConsulta($sql);
        }

        public function listarRequici($idservicios)
        {
          $sql="SELECT 
          `servicios`.`nombre`,
          `servicios`.`idservicios`,
          `norma_requisito`.`norma`,
          `norma_requisito`.`descripcion_requisito`
        FROM
          `servicios_norma_requisito`
          INNER JOIN `norma_requisito` ON (`servicios_norma_requisito`.`norma_requisito_idnorma_requisito` = `norma_requisito`.`idnorma_requisito`)
          INNER JOIN `servicios` ON (`servicios_norma_requisito`.`servicios_idservicios` = `servicios`.`idservicios`)
          WHERE servicios.idservicios='$idservicios'";
          return ejecutarConsulta($sql);
        }

        public function select(){
        $sql="SELECT * FROM servicios where estado=1";
        return ejecutarConsulta($sql);
        }

        
    }
?>