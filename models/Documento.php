<?php
    class Documento extends Conectar{

        public function registrar_documento($area_id,$tra_id,$doc_externo,$tip_id,$doc_rfc,$doc_nom,$doc_descrip,$usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO tm_documento
                (area_id,tra_id,doc_externo,tip_id,doc_rfc,doc_nom,doc_descrip,usu_id)
                VALUES
                (?,?,?,?,?,?,?,?)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_id);
            $sql->bindValue(2,$tra_id);
            $sql->bindValue(3,$doc_externo);
            $sql->bindValue(4,$tip_id);
            $sql->bindValue(5,$doc_rfc);
            $sql->bindValue(6,$doc_nom);
            $sql->bindValue(7,$doc_descrip);
            $sql->bindValue(8,$usu_id);
            $sql->execute();

            $sql1="SELECT LAST_INSERT_ID() as 'doc_id'";
            $sql1=$conectar->prepare($sql1);
            $sql1->execute();
            return $sql1->fetchAll(pdo::FETCH_ASSOC);
        }

        public function insert_documento_detalle($doc_id,$det_nom,$usu_id,$det_tipo){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO td_documento_detalle (doc_id,det_nom,usu_id,det_tipo)
                VALUES (?,?,?,?)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$doc_id);
            $sql->bindValue(2,$det_nom);
            $sql->bindValue(3,$usu_id);
            $sql->bindValue(4,$det_tipo);
            $sql->execute();
        }

        public function get_documento_x_id($doc_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
            tm_documento.doc_id,
            tm_documento.area_id,
            tm_area.area_nom,
            tm_area.area_correo,
            tm_documento.doc_externo,
            tm_documento.doc_rfc,
            tm_documento.doc_nom,
            tm_documento.doc_descrip,
            tm_documento.tra_id,
            tm_tramite.tra_nom,
            tm_documento.tip_id,
            tm_tipo.tip_nom,
            tm_documento.usu_id,
            tm_usuario.usu_nomape,
            tm_usuario.usu_correo,
            tm_documento.doc_estado,
            tm_documento.doc_respuesta,
            COALESCE(contador.cant,0) AS cant,
            CONCAT(DATE_FORMAT(tm_documento.fech_crea,'%m'),'-',DATE_FORMAT(tm_documento.fech_crea,'%Y'),'-',tm_documento.doc_id) 
            AS nrotramite
            FROM tm_documento
            INNER JOIN tm_area ON tm_documento.area_id = tm_area.area_id
            INNER JOIN tm_tramite ON tm_documento.tra_id = tm_tramite.tra_id
            INNER JOIN tm_tipo ON tm_documento.tip_id = tm_tipo.tip_id
            INNER JOIN tm_usuario ON tm_documento.usu_id = tm_usuario.usu_id
            LEFT JOIN (
                SELECT doc_id,COUNT(*) AS cant
                FROM td_documento_detalle 
                WHERE doc_id= ?
                GROUP BY doc_id
            ) contador ON tm_documento.doc_id = contador.doc_id
            WHERE tm_documento.doc_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$doc_id);
            $sql->bindValue(2,$doc_id);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function get_documento_x_usu($usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
            tm_documento.doc_id,
            tm_documento.area_id,
            tm_area.area_nom,
            tm_area.area_correo,
            tm_documento.doc_externo,
            tm_documento.doc_rfc,
            tm_documento.doc_nom,
            tm_documento.doc_descrip,
            tm_documento.tra_id,
            tm_tramite.tra_nom,
            tm_documento.tip_id,
            tm_tipo.tip_nom,
            tm_documento.usu_id,
            tm_usuario.usu_nomape,
            tm_usuario.usu_correo,
            tm_documento.doc_estado,
            CONCAT(DATE_FORMAT(tm_documento.fech_crea,'%m'),'-',DATE_FORMAT(tm_documento.fech_crea,'%Y'),'-',tm_documento.doc_id) 
            AS nrotramite
            FROM tm_documento
            INNER JOIN tm_area ON tm_documento.area_id = tm_area.area_id
            INNER JOIN tm_tramite ON tm_documento.tra_id = tm_tramite.tra_id
            INNER JOIN tm_tipo ON tm_documento.tip_id = tm_tipo.tip_id
            INNER JOIN tm_usuario ON tm_documento.usu_id = tm_usuario.usu_id
            WHERE tm_documento.usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_id);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function get_documento_x_area($area_id,$doc_estado){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
                tm_documento.doc_id,
                tm_documento.area_id,
                tm_area.area_nom,
                tm_area.area_correo,
                tm_documento.doc_externo,
                tm_documento.doc_rfc,
                tm_documento.doc_nom,
                tm_documento.doc_descrip,
                tm_documento.tra_id,
                tm_tramite.tra_nom,
                tm_documento.tip_id,
                tm_tipo.tip_nom,
                tm_documento.usu_id,
                tm_usuario.usu_nomape,
                tm_usuario.usu_correo,
                tm_documento.doc_estado,
                CONCAT(DATE_FORMAT(tm_documento.fech_crea,'%m'),'-',DATE_FORMAT(tm_documento.fech_crea,'%Y'),'-',tm_documento.doc_id) 
            AS nrotramite
                FROM tm_documento
                INNER JOIN tm_area ON tm_documento.area_id = tm_area.area_id
                INNER JOIN tm_tramite ON tm_documento.tra_id = tm_tramite.tra_id
                INNER JOIN tm_tipo ON tm_documento.tip_id = tm_tipo.tip_id
                INNER JOIN tm_usuario ON tm_documento.usu_id = tm_usuario.usu_id
                WHERE tm_documento.area_id = ?
                AND tm_documento.doc_estado = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_id);
            $sql->bindValue(2,$doc_estado);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function get_documento_detalle_x_doc_id($doc_id,$det_tipo){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
                td_documento_detalle.det_id,
                td_documento_detalle.doc_id,
                td_documento_detalle.det_nom,
                td_documento_detalle.usu_id,
                tm_usuario.usu_nomape,
                tm_usuario.usu_correo,
                tm_usuario.usu_img,
                td_documento_detalle.fech_crea 
                FROM td_documento_detalle
                INNER JOIN tm_usuario ON td_documento_detalle.usu_id = tm_usuario.usu_id
                WHERE
                td_documento_detalle.doc_id = ?
                AND td_documento_detalle.det_tipo = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$doc_id);
            $sql->bindValue(2,$det_tipo);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function actualizar_respuesta_documento($doc_id,$doc_respuesta,$doc_usu_terminado){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_documento
                SET
                    doc_respuesta = ?,
                    doc_usu_terminado = ?,
                    fech_terminado = NOW(),
                    doc_estado='Terminado'
                WHERE
                    doc_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$doc_respuesta);
            $sql->bindValue(2,$doc_usu_terminado);
            $sql->bindValue(3,$doc_id);
            $sql->execute();
        }

        public function get_documento_x_usu_terminado($doc_usu_terminado){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
                tm_documento.doc_id,
                tm_documento.area_id,
                tm_area.area_nom,
                tm_area.area_correo,
                tm_documento.doc_externo,
                tm_documento.doc_rfc,
                tm_documento.doc_nom,
                tm_documento.doc_descrip,
                tm_documento.tra_id,
                tm_tramite.tra_nom,
                tm_documento.tip_id,
                tm_tipo.tip_nom,
                tm_documento.usu_id,
                tm_usuario.usu_nomape,
                tm_usuario.usu_correo,
                tm_documento.doc_estado,
                CONCAT(DATE_FORMAT(tm_documento.fech_crea,'%m'),'-',DATE_FORMAT(tm_documento.fech_crea,'%Y'),'-',tm_documento.doc_id) 
            AS nrotramite
                FROM tm_documento
                INNER JOIN tm_area ON tm_documento.area_id = tm_area.area_id
                INNER JOIN tm_tramite ON tm_documento.tra_id = tm_tramite.tra_id
                INNER JOIN tm_tipo ON tm_documento.tip_id = tm_tipo.tip_id
                INNER JOIN tm_usuario ON tm_documento.usu_id = tm_usuario.usu_id
                WHERE tm_documento.doc_usu_terminado = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$doc_usu_terminado);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

    }
?>