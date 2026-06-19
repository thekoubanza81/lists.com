<?php 

    function connectDatabase() {
        $db_connect = new PDO("mysql:host=localhost; dbname=congo", "root", "");
        if (!$db_connect) {
            echo "Error ! Cannot connect to the database !";
        }
    }

?>