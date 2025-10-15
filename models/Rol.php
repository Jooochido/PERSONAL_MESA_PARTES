<?php
    class Rol extends Conectar{

        public function get_rol(){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_rol 
            WHERE est=1
            ORDER BY rol_nom";
            $sql=$conectar->prepare($sql);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function insert_rol($rol_nom){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO tm_rol (rol_nom) VALUES (?)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_nom);
            $sql->execute();
        }

        public function update_rol($rol_id,$rol_nom){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_rol
            SET
                rol_nom = ?,
                fech_modi = NOW()
            WHERE
                rol_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_nom);
            $sql->bindValue(2,$rol_id);
            $sql->execute();
        }

        public function get_rol_nombre($rol_nom){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_rol
                WHERE rol_nom = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_nom);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function get_rol_x_id($rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_rol
                WHERE rol_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_id);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function eliminar_rol($rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_rol
                    SET
                        est = 0,
                        fech_elim = NOW()
                    WHERE
                        rol_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_id);
            $sql->execute();
        }

        public function get_rol_menu_permisos($rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT COUNT(*) AS count FROM td_menu_detalle WHERE rol_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_id);
            $sql->execute();
            $result = $sql->fetch(PDO::FETCH_ASSOC);
            $count = $result ? (int)$result['count'] : 0;

            if ($count == 0) {
                $sql = "INSERT INTO td_menu_detalle(rol_id,men_id)
                        SELECT ?, men_id FROM tm_menu WHERE est=1";
                $sql = $conectar->prepare($sql);
                $sql->execute([$rol_id]);
            } else {
                $sql = "INSERT INTO td_menu_detalle(rol_id,men_id)
                        SELECT ?, men_id FROM tm_menu
                        WHERE est=1 AND men_id NOT IN 
                        (SELECT men_id FROM td_menu_detalle WHERE rol_id = ?)";
                $sql = $conectar->prepare($sql);
                $sql->execute([$rol_id, $rol_id]);
            }

            $sql = "SELECT 
                td_menu_detalle.mend_id,
                td_menu_detalle.rol_id,
                td_menu_detalle.mend_permi,
                tm_menu.men_id,
                tm_menu.men_nom,
                tm_menu.men_nom_vista,
                tm_menu.men_icon,
                tm_menu.men_ruta
            FROM td_menu_detalle
            INNER JOIN tm_menu ON tm_menu.men_id = td_menu_detalle.men_id
            WHERE td_menu_detalle.rol_id = ?
            AND tm_menu.est=1";
            $sql = $conectar->prepare($sql);
            $sql->execute([$rol_id]);
            return $sql->fetchAll(PDO::FETCH_ASSOC);
        }

        public function habilitar_rol_menu($mend_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE td_menu_detalle
                SET
                    mend_permi = 'Si',
                    fech_modi = NOW()
                WHERE
                    mend_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$mend_id);
            $sql->execute();
        }

        public function deshabilitar_rol_menu($mend_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE td_menu_detalle
                SET
                    mend_permi = 'No',
                    fech_modi = NOW()
                WHERE
                    mend_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$mend_id);
            $sql->execute();
        }

        public function get_menu_x_rol($rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT
                td_menu_detalle.mend_id, 
                tm_menu.men_id,
                tm_menu.men_nom,
                tm_menu.men_nom_vista,
                tm_menu.men_icon,
                tm_menu.men_ruta
                FROM td_menu_detalle
                INNER JOIN tm_menu ON td_menu_detalle.men_id = tm_menu.men_id
                WHERE
                td_menu_detalle.rol_id = ?
                AND tm_menu.est=1
                AND td_menu_detalle.mend_permi = 'Si'";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_id);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

        public function validar_menu_x_rol($rol_id,$men_nom){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT
                td_menu_detalle.mend_id, 
                tm_menu.men_id,
                tm_menu.men_nom,
                tm_menu.men_nom_vista,
                tm_menu.men_icon,
                tm_menu.men_ruta
                FROM td_menu_detalle
                INNER JOIN tm_menu ON td_menu_detalle.men_id = tm_menu.men_id
                WHERE
                td_menu_detalle.rol_id = ?
                AND tm_menu.men_nom = ?
                AND tm_menu.est = 1
                AND td_menu_detalle.mend_permi = 'Si'";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$rol_id);
            $sql->bindValue(2,$men_nom);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }

    }
?>