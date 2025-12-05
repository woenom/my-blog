<?php
    $servername = getenv('DB_HOST');
    $username = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $database = getenv('MYSQL_DATABASE');

    $connection = new mysqli($servername, $username, $password, $database);

    if($connection->connect_error){
      die('Connection failed:'.$connection->connect_error);
    }
?>