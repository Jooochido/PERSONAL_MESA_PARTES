<?php
    class Area extends Conectar{

        public function get_area(){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_area WHERE est=1
            ORDER BY area_nom";
            $sql=$conectar->prepare($sql);
            
            $sql->execute();
            return $sql->fetchAll();
        }

        public function insert_area($area_nom,$area_correo){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO tm_area (area_nom,area_correo) VALUES (?,?)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_nom);
            $sql->bindValue(2,$area_correo);
            
            $sql->execute();
        }

        public function update_area($area_id,$area_nom,$area_correo){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_area
            SET
                area_nom = ?,
                area_correo = ?,
                fech_modi = NOW()
            WHERE
                area_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_nom);
            $sql->bindValue(2,$area_correo);
            $sql->bindValue(3,$area_id);
            
            $sql->execute();
        }

        public function get_area_nombre($area_nom){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_area
                WHERE area_nom = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_nom);
            
            $sql->execute();
            return $sql->fetchAll();
        }

        public function get_area_x_id($area_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_area
                WHERE area_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_id);
            
            $sql->execute();
            return $sql->fetchAll();
        }

        public function eliminar_area($area_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_area
                    SET
                        est = 0,
                        fech_elim = NOW()
                    WHERE
                        area_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$area_id);
            
            $sql->execute();
        }

        public function get_area_usuario_permisos($usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT COUNT(*) AS count FROM td_area_detalle WHERE usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_id);
            $sql->execute();
            $result = $sql->fetch(PDO::FETCH_ASSOC);
            $count = $result ? (int)$result['count'] : 0;

            if ($count == 0) {
                $sql = "INSERT INTO td_area_detalle(usu_id, area_id)
                        SELECT ?, area_id FROM tm_area WHERE est=1";
                $sql = $conectar->prepare($sql);
                $sql->execute([$usu_id]);
            } else {
                $sql = "INSERT INTO td_area_detalle(usu_id, area_id)
                        SELECT ?, area_id FROM tm_area 
                        WHERE est=1 AND area_id NOT IN 
                        (SELECT area_id FROM td_area_detalle WHERE usu_id = ?)";
                $sql = $conectar->prepare($sql);
                $sql->execute([$usu_id, $usu_id]);
            }

            $sql = "SELECT 
                td_area_detalle.aread_id,
                td_area_detalle.area_id,
                td_area_detalle.aread_permi,
                tm_area.area_nom,
                tm_area.area_correo 
            FROM td_area_detalle
            INNER JOIN tm_area ON tm_area.area_id = td_area_detalle.area_id
            WHERE td_area_detalle.usu_id = ?
            AND tm_area.est=1";
            $sql = $conectar->prepare($sql);
            $sql->execute([$usu_id]);
            return $sql->fetchAll(PDO::FETCH_ASSOC);
        }

        public function habilitar_area_usuario($aread_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE td_area_detalle
                SET
                    aread_permi = 'Si',
                    fech_modi = NOW()
                WHERE
                    aread_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$aread_id);
            
            $sql->execute();
        }

        public function deshabilitar_area_usuario($aread_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE td_area_detalle
                SET
                    aread_permi = 'No',
                    fech_modi = NOW()
                WHERE
                    aread_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$aread_id);
            $sql->execute();
        }
    }
?>