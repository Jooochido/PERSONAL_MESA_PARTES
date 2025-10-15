<?php
    class Usuario extends Conectar{

        private $key = "MesaDePartes";
        private $cipher = "aes-256-cbc";

        public function login(){
            $conectar = parent::conexion();
            parent::set_names();
            if(isset($_POST["enviar"])){
                $correo = $_POST["usu_correo"];
                $pass = $_POST["usu_pass"];
                if(empty($correo) or empty($pass)){
                    header("Location:".Conectar::ruta()."index.php?m=2");
                    exit();
                }else{
                    $sql="SELECT * FROM tm_usuario WHERE usu_correo = ? AND rol_id = 1 AND est=1";
                    $sql=$conectar->prepare($sql);
                    $sql->bindValue(1,$correo);
                    $sql->execute();
                    $resultado=$sql->fetch();
                    if($resultado){
                        $textoCifrado = $resultado["usu_pass"];

                        $iv_dec = substr(base64_decode($textoCifrado), 0, openssl_cipher_iv_length($this->cipher));
                        $cifradoSinIV = substr(base64_decode($textoCifrado), openssl_cipher_iv_length($this->cipher));
                        $textoDecifrado = openssl_decrypt($cifradoSinIV, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv_dec);

                        if($textoDecifrado==$pass){
                            if(is_array($resultado) and count($resultado)>0){
                                $_SESSION["usu_id"] = $resultado["usu_id"];
                                $_SESSION["usu_nomape"] = $resultado["usu_nomape"];
                                $_SESSION["usu_correo"] = $resultado["usu_correo"];
                                $_SESSION["usu_img"] = $resultado["usu_img"];
                                $_SESSION["rol_id"] = $resultado["rol_id"];
                                header("Location:".Conectar::ruta()."view/Home/");
                                exit();
                            }
                        }else{
                            header("Location:".Conectar::ruta()."index.php?m=3");
                            exit();
                        }
                    }else{
                        header("Location:".Conectar::ruta()."index.php?m=1");
                        exit();
                    }
                }

            }
        }

        public function login_colaborador(){
            $conectar = parent::conexion();
            parent::set_names();
            if(isset($_POST["enviar"])){
                $correo = $_POST["usu_correo"];
                $pass = $_POST["usu_pass"];
                if(empty($correo) and empty($pass)){
                    header("Location:".conectar::ruta()."view/AccesoPersonal/index.php?m=2");
                    exit();
                }else{
                    $sql="SELECT * FROM tm_usuario WHERE usu_correo = ? AND rol_id IN (2,3) AND est=1";
                    $sql=$conectar->prepare($sql);
                    $sql->bindValue(1,$correo);
                    $sql->execute();
                    $resultado=$sql->fetch();
                    if($resultado){
                        $textoCifrado = $resultado["usu_pass"];

                        $iv_dec = substr(base64_decode($textoCifrado), 0, openssl_cipher_iv_length($this->cipher));
                        $cifradoSinIV = substr(base64_decode($textoCifrado), openssl_cipher_iv_length($this->cipher));
                        $textoDecifrado = openssl_decrypt($cifradoSinIV, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv_dec);

                        if($textoDecifrado==$pass){
                            if(is_array($resultado) and count($resultado)>0){
                                $_SESSION["usu_id"] = $resultado["usu_id"];
                                $_SESSION["usu_nomape"] = $resultado["usu_nomape"];
                                $_SESSION["usu_correo"] = $resultado["usu_correo"];
                                $_SESSION["usu_img"] = $resultado["usu_img"];
                                $_SESSION["rol_id"] = $resultado["rol_id"];
                                header("Location:".Conectar::ruta()."view/HomeColaborador/");
                                exit();
                            }
                        }else{
                            header("Location:".Conectar::ruta()."view/AccesoPersonal/index.php?m=3");
                            exit();
                        }
                    }else{
                        header("Location:".Conectar::ruta()."view/AccesoPersonal/index.php?m=1");
                        exit();
                    }
                }

            }

        }

        public function registrar_usuario($usu_nomape,$usu_correo,$usu_pass,$usu_img,$est){

            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
            $cifrado = openssl_encrypt($usu_pass, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);
            $textoCifrado = base64_encode($iv . $cifrado);

            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO tm_usuario
                (usu_nomape,usu_correo,usu_pass,usu_img,rol_id,est)
                VALUES
                (?,?,?,?,1,?)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_nomape);
            $sql->bindValue(2,$usu_correo);
            $sql->bindValue(3,$textoCifrado);
            $sql->bindValue(4,$usu_img);
            $sql->bindValue(5,$est);
            $sql->execute();

            $sql1="SELECT LAST_INSERT_ID() as 'usu_id'";
            $sql1=$conectar->prepare($sql1);
            $sql1->execute();
            return $sql1->fetchAll();
        }

        public function get_usuario_correo($usu_correo){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_usuario
                WHERE usu_correo = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_correo);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function get_usuario_id($usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT * FROM tm_usuario
                WHERE usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_id);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function activar_usuario($usu_id){

            $iv_dec = substr(base64_decode($usu_id), 0, openssl_cipher_iv_length($this->cipher));
            $cifradoSinIV = substr(base64_decode($usu_id), openssl_cipher_iv_length($this->cipher));
            $textoDecifrado = openssl_decrypt($cifradoSinIV, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv_dec);

            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_usuario
                    SET
                        est=1,
                        fech_acti = NOW()
                    WHERE
                        usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$textoDecifrado);
            $sql->execute();
        }

        public function recuperar_usuario($usu_correo,$usu_pass){

            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cipher));
            $cifrado = openssl_encrypt($usu_pass, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);
            $textoCifrado = base64_encode($iv . $cifrado);

            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_usuario
                SET
                usu_pass = ?
                WHERE
                usu_correo = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$textoCifrado);
            $sql->bindValue(2,$usu_correo);
            $sql->execute();
        }

        public function insert_colaborador($usu_nomape,$usu_correo,$rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="INSERT INTO tm_usuario
            (usu_nomape,usu_correo,usu_img,rol_id,est)
            VALUES
            (?,?,'../../public/picture/avatar.png',?,1)";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_nomape);
            $sql->bindValue(2,$usu_correo);
            $sql->bindValue(3,$rol_id);
            $sql->execute();

            $sql1="SELECT LAST_INSERT_ID() as 'usu_id'";
            $sql1=$conectar->prepare($sql1);
            $sql1->execute();
            return $sql1->fetchAll();
        }

        public function get_colaborador(){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT
                tm_usuario.usu_id,
                tm_usuario.usu_nomape,
                tm_usuario.usu_correo,
                tm_usuario.rol_id,
                tm_rol.rol_nom,
                tm_usuario.fech_crea
                FROM tm_usuario
                INNER JOIN tm_rol ON tm_usuario.rol_id = tm_rol.rol_id
                WHERE tm_usuario.est = 1
                AND tm_usuario.rol_id IN (2,3)
                ORDER BY usu_nomape";
            $sql=$conectar->prepare($sql);
            $sql->execute();
            return $sql->fetchAll();
        }

        public function update_colaborador($usu_id,$usu_nomape,$usu_correo,$rol_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_usuario
            SET
                usu_nomape = ?,
                usu_correo = ?,
                rol_id = ?,
                fech_modi = NOW()
            WHERE
                usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_nomape);
            $sql->bindValue(2,$usu_correo);
            $sql->bindValue(3,$rol_id);
            $sql->bindValue(4,$usu_id);
            $sql->execute();
        }

        public function eliminar_colaborador($usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="UPDATE tm_usuario
                    SET
                        est = 0,
                        fech_elim = NOW()
                    WHERE
                        usu_id = ?";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_id);
            $sql->execute();
        }

        public function get_usuario_permiso_area($usu_id){
            $conectar = parent::conexion();
            parent::set_names();
            $sql="SELECT 
                td_area_detalle.aread_id,
                td_area_detalle.area_id,
                td_area_detalle.aread_permi,
                tm_area.area_nom,
                tm_area.area_correo 
                FROM td_area_detalle
                INNER JOIN tm_area ON tm_area.area_id = td_area_detalle.area_id
                WHERE 
                td_area_detalle.usu_id = ?
                AND td_area_detalle.aread_permi = 'Si'
                AND tm_area.est=1";
            $sql=$conectar->prepare($sql);
            $sql->bindValue(1,$usu_id);
            $sql->execute();
            return $sql->fetchAll(pdo::FETCH_ASSOC);
        }
    }
?>