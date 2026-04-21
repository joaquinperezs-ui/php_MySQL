<?php
 // Parametros a configurar para la conexion de la base de datos
            $host = "localhost"; // nombre delservidor que se usa en La DB
            $basededatos = "";// nombre de La DB
            
            $usuariodb = ""; // nombre de usuario del servidor
            $clavedb = "";// clave de nombre de usuario del servidor
            //Lista de Tablas
            $tabla_db1 = "";

            // tabla de usuarios
            error_reporting(0);//No me muestra errores
            
            $conexion = new mysqli($host, $usuariodb, $clavedb, $basededatos);    

            if ($conexion->connect_errno) {
            echo "Nuestro sitio experimenta fallos....";
            exit();
            }
            
?>  