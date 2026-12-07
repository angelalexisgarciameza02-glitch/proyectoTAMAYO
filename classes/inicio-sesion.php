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
                    echo "Correo o contraseña incorrectos.";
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

            $reqQuery = 'insert into usuarios (correo, pass) values ("'.$this->correo.'", "'.$this->pass.'");';
            
            $query = $dbc->prepare($reqQuery);

            if($query->execute()){
                $dbc = dbClose();
                return true;
            }
            else{
                return false;
            }
        }
    }

?>