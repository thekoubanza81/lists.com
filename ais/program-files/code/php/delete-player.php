<?php
    if (isset($_POST)) {
        if (isset($_GET['playerId']) && isset($_POST['delete'])) {
            $query = "delete from players where playerId = '".$_GET['playerId']."'";
            $db_connect -> exec($query);
            $_SESSION['message']['delete'] = "Player deleted successfully !";
            header("location:index.php");
            exit();
        }
    }