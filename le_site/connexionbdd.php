<?php
    $host = "localhost";
    $dbusername ="root";
    $dbmdp ="";
    $dbname = "citation";

    $conn = new mysqli($host,$dbusername,$dbmdp,$dbname);

    if ($conn->connect_error) {
        die("connexion à la base de donnée échouée" . $conn->connect_error); 
    }
?>