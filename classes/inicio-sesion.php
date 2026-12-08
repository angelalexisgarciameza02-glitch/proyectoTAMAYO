<?php

    require_once("../config/db.php");

    class Usuario{

        //Atributos
        private $correo;
        private $pass;

        //Constructor
        function __construct($correo="", $pwd=""){
            $this->correo = $correo;
            $this->pass = $pwd;
        }

        //Métodos
        function login(){
            $dbc = dbOpen();

            $logQuery = $dbc->prepare("SELECT * FROM usuarios WHERE correo = ? and pass = ? and estatus = 1");
            $logQuery->bindParam(1, $this->correo);
            $logQuery->bindParam(2, $this->pass);

            if($logQuery->execute()){
                $count = $logQuery->fetchColumn();

                if($count > 0){
                    http_response_code(201);
                    session_start();
                    $_SESSION["correo"] = $this->correo;
                    dbClose();
                    header("refresh:0; url=../panel-administracion.php");
                    die();
                }
                else{
                    http_response_code(401);
                    echo "Correo o contraseña incorrectos";
                    dbClose();
                    header("refresh:3; url=../inicio-sesion.php");
                    die();
                }
            }
            http_response_code(401);
            dbClose();
            header("refresh:3; url=../inicio-sesion.php");
            die();
        }

        function logout(){
            session_start();
            session_destroy();
            header("refresh:0; url=../inicio-sesion.php");
            die();
        }

        function registro(){
            $dbc = dbOpen();

            $checkQuery = $dbc->prepare("SELECT COUNT(*) FROM usuarios WHERE correo = ?");
            $checkQuery->bindParam(1, $this->correo);
            $checkQuery->execute();

            if($checkQuery->fetchColumn() > 0){
                http_response_code(409);
                echo "Este correo ya fue registrado. Intenta con otro o inicia sesión.";
                dbClose();
                header("refresh:3; url=../registro-usuario.php");
                die();
            }

            $reqQuery = $dbc->prepare("INSERT INTO usuarios (correo, pass) VALUES (?, ?)");
            $reqQuery->bindParam(1, $this->correo);
            $reqQuery->bindParam(2, $this->pass);

            if($reqQuery->execute()){
                http_response_code(201);
                echo "Tu correo se registró correctamente. Ya puedes iniciar sesión.";
                dbClose();
                header("refresh:5; url=../inicio-sesion.php");
                die();
            }
            else{
                http_response_code(500);
                echo "No se pudo completar el registro. Inténtalo de nuevo.";
                dbClose();
                header("refresh:5; url=../registro-usuario.php");
                die();
            }
        }
    }

//https://webreference.com/php/database/prepared-statements/ uso de prepared statements para evitar inyecciones SQL

?>