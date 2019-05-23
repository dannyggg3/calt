
<?php
    require "../config/Conexion.php";
    
    Class Abrasamiento_suela
    {
      public function _construct(){
    
      }
      
      public function insertar($tipo_cliente,$id_cliente,$v0,$v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10,$v11,$v12,$v13,$v14,$v15,$v16,$v17,$v18,
      $v19,$v20,$v21,$v22,$v23,$v24,$v25,$v26,$v27,$v28,$v29,$v30,$v31,$v32,$v33,$v34,$v35,$v36,$v37,$v38,$v39,$v40,$v41,$v42,$v43,$v44,$v45){

        $variables=['1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23',
                    '24','25','26','27','28','29','30','31','32','33','34','35','36','37','38','39','40','41','42','43','44','45','46'];

        $res_variables=[$v0,$v1,$v2,$v3,$v4,$v5,$v6,$v7,$v8,$v9,$v10,$v11,$v12,$v13,$v14,$v15,$v16,$v17,$v18,$v19,$v20,$v21,$v22,$v23,$v24,$v25,
                        $v26,$v27,$v28,$v29,$v30,$v31,$v32,$v33,$v34,$v35,$v36,$v37,$v38,$v39,$v40,$v41,$v42,$v43,$v44,$v45];

        $sw=true;
        if($tipo_cliente=="Clientes"){
            $sql="INSERT INTO `tipo_ensayo_solicitd`( `tipo_cliente`, `solicitud_idsolicitud`, `fecha`, `tipo_ensayo_idtipo_ensayo`) 
            VALUES ('$tipo_cliente','$id_cliente','CURDATE()','1')";

            $tipo_ensayo_solicitd_idtipo_ensayo_solicitd=ejecutarConsulta_retornarID($sql);

            $num_elementos=0;
            
            while ($num_elementos < count($variables)) {

            $sql_detalle=sprintf("INSERT INTO `tipo_ensayo_resp`( `rep_variable`, `tipo_ensayo_solicitd_idtipo_ensayo_solicitd`, `variables_ensayo_idvariables_ensayo`) 
            VALUES ('%s','%s','%s')",$res_variables[$num_elementos],$tipo_ensayo_solicitd_idtipo_ensayo_solicitd,$variables[$num_elementos]);
            ejecutarConsulta($sql_detalle) or $sw=false;
            $num_elementos=$num_elementos+1;
            }

        }else{
            $sql="INSERT INTO `tipo_ensayo_solicitd`( `tipo_cliente`, `solicitud_empresa_idsolicitud_empresa`, `fecha`, `tipo_ensayo_idtipo_ensayo`) 
            VALUES ('$tipo_cliente','$id_cliente','CURDATE()','1')";

            $tipo_ensayo_solicitd_idtipo_ensayo_solicitd=ejecutarConsulta_retornarID($sql);

            $num_elementos=0;
            
            while ($num_elementos < count($variables)) {

            $sql_detalle=sprintf("INSERT INTO `tipo_ensayo_resp`( `rep_variable`, `tipo_ensayo_solicitd_idtipo_ensayo_solicitd`, `variables_ensayo_idvariables_ensayo`) 
            VALUES ('%s','%s','%s')",$res_variables[$num_elementos],$tipo_ensayo_solicitd_idtipo_ensayo_solicitd,$variables[$num_elementos]);
            ejecutarConsulta($sql_detalle) or $sw=false;
            $num_elementos=$num_elementos+1;
            }

        }
        return $sw;
       
      }

        public function listar(){
            $sql="SELECT 
            `tipo_ensayo_solicitd`.`idtipo_ensayo_solicitd`,
            `tipo_ensayo_solicitd`.`tipo_cliente`,
            `tipo_ensayo_solicitd`.`solicitud_empresa_idsolicitud_empresa`,
            `tipo_ensayo_solicitd`.`solicitud_idsolicitud`,
            `tipo_ensayo_solicitd`.`fecha`,
            `tipo_ensayo_solicitd`.`tipo_ensayo_idtipo_ensayo`
          FROM
            `tipo_ensayo_solicitd`
          ";
           return ejecutarConsulta($sql);
        }

        public function datosClienteSolicits($idsolicitud){
            $sql="SELECT 
            `solicitud`.`numero_solicitud`,
            `cliente`.`codigo_cliente`,
            `cliente`.`nombre_cliente`
          FROM
            `solicitud`
            INNER JOIN `cliente` ON (`solicitud`.`cliente_idcliente` = `cliente`.`idcliente`)
            WHERE  `solicitud`.`idsolicitud`='$idsolicitud'";
            return ejecutarConsulta($sql);
        }

        public function datosEmpresaSolicitd($idsolicitud_empresa){
            $sql="SELECT 
            `solicitud_empresa`.`idsolicitud_empresa`,
            `solicitud_empresa`.`numero_solicitud`,
            `empresa`.`codigo_empresa`,
            `empresa`.`nombre_empresa`
          FROM
            `solicitud_empresa`
            INNER JOIN `empresa` ON (`solicitud_empresa`.`empresa_idempresa` = `empresa`.`idempresa`)
          WHERE `solicitud_empresa`.`idsolicitud_empresa`='$idsolicitud_empresa'";
           return ejecutarConsulta($sql);
        }

    
        public function selectClientes(){
        $sql="SELECT 
      
        `solicitud`.`numero_solicitud`,
        `cliente`.`codigo_cliente`,
        `cliente`.`nombre_cliente`,
        `solicitud`.`estado`,
         solicitud.idsolicitud
      FROM
        `solicitud`
        INNER JOIN `cliente` ON (`solicitud`.`cliente_idcliente` = `cliente`.`idcliente`)
        WHERE `solicitud`.`estado`=1";
        return ejecutarConsulta($sql);
        }

        public function selectEmpresas(){
            $sql="SELECT 
            `solicitud_empresa`.`numero_solicitud`,
            `solicitud_empresa`.`estado`,
            `empresa`.`codigo_empresa`,
            `empresa`.`nombre_empresa`,
            `solicitud_empresa`.`idsolicitud_empresa`
          FROM
            `solicitud_empresa`
            INNER JOIN `empresa` ON (`solicitud_empresa`.`empresa_idempresa` = `empresa`.`idempresa`)
          WHERE `solicitud_empresa`.`estado` = 1 ";
            return ejecutarConsulta($sql);
            }        
    }
?>