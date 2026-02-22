<?php
//Dans ce fichier je gère la connexion à la base de données 
    $database = new PDO("mysql:host=localhost; dbname=phprestapi; charset=utf8", 'root', '');
    $database -> setAttribute(PDO::ATTR_EMULATE_PREPARES, false ); //  la manière dont les requees prepares sont executés
    $database -> setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true); // maniere dont les les resultats sont stockées ou execution ligne par ligne.
    $database -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);//mode de taitemet es errurs.
    define('APP_NAME', 'php rest api');
?>