<?php
    $firstname = "";
    $lastname = "";
    $username = "";
    $height = "";
    $weight = "";
    $birthdate = "";
    $strongFoot = "";
    $position1 = "";
    $position2 = "";
    $position3 = "";
    $position4 = "";
    $championship = "";
    $division = "";
    $club = "";
    $status = "";
    $secondNationality = "";

    if(isset($_GET['playerId'])) {
        $playerId = $_GET['playerId'];
        $query = "select * from players where playerId = '$playerId'";
        $data = $db_connect -> query($query);
        foreach ($data as $item) {
            $firstname = $item[1];
            $lastname = $item[2];
            $username = $item[3];
            $height = $item[4];
            $weight = $item[5];
            $birthdate = $item[6];
            $strongFoot = "";
            $position1 = "";
            $position2 = "";
            $position3 = "";
            $position4 = "";
            $championship = "";
            $division = "";
            $club = $item[14];
            $status = "";
            $secondNationality = "";
        }
    }
?>