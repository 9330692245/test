<?php
    $server= "localhost";
    $username= "root";
    $password= "";
    $dbname= "crud";

    $con= new mysqli($server, $username, $password, $dbname);
    if($con->connect_error) {
        echo "Connection Failed";
    }
    echo "Connection successful";
?>