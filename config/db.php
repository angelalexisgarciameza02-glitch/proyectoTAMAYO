<?php

    DEFINE('DBHOST', 'localhost');
    DEFINE('DBPORT', '3306');
    DEFINE('DBUSER', 'root');
    DEFINE('DBPASS', '');
    DEFINE('DBNAME', 'dulceria');

    $dbc = null;

    //Conexión a la base de datos
    function dbOpen(){
        try{
            $dbc = new pdo('mysql:host='.DBHOST.';port='.DBPORT.';dbname='.DBNAME, DBUSER, DBPASS,array(PDO::ATTR_PERSISTENT => true));
            echo "<script>console.log('Conexion abierta');</script>";
            return $dbc;
        }
        catch(pdoException $e){
            echo "Ocurrio un error  de conexion, consulte la consola para saber mas.";
            echo "<script>console.log(\"". $e->getMessage() ."\");</script>";
            return null;
        }
    }

    //Cierre de la conexión a la base de datos
    function dbClose(){
        $dbc = null;
        return $dbc;
    }

?>