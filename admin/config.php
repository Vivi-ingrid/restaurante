<?php

    $dbname = 'restaurante';
    $host = 'localhost:4307'; 
    $dbuser = 'root';
    $dbpass = '';

    try{
        $db = new PDO("mysql:dbname=".$dbname.";host=" .$host,$dbuser,$dbpass);

    } catch(PDOException $e){
    echo "Erro na conexão" . $e->getMessage();
        exit();
    }
    define('BASE_URL','http://localhost/restaurante/')

?>
