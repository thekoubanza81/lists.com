<?php
    if (isset($_POST)) {
        if (isset($_POST['insert'])) {
            if (empty($_POST['firstname'])) {
                $_SESSION['message']['failure'] = "Fill the firstname input !";
                header("location:index.php");
                exit();
            } else if (!preg_match("#^[A-Za-zéèàïêûüç'ù. -]+$#", $_POST['firstname'])) {
                $_SESSION['message']['failure'] = "Firstname invalid !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['firstname']) < 3 || strlen($_POST['firstname']) > 30) {
                $_SESSION['message']['failure'] = "Firstname gotta have between 3 and 30 characters !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['lastname'])) {
                $_SESSION['message']['failure'] = "Fill the lastname input !";
                header("location:index.php");
                exit();
            } else if (!preg_match("#^[A-Za-zéèàïêûüç'ù. -]+$#", $_POST['lastname'])) {
                $_SESSION['message']['failure'] = "Lastname invalid !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['lastname']) < 3 || strlen($_POST['lastname']) > 30) {
                $_SESSION['message']['failure'] = "Lastname gotta have between 3 and 30 characters !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['insta-username'])) {
                $_SESSION['message']['failure'] = "Fill the instagram username input !";
                header("location:index.php");
                exit();
            } else if (!preg_match("#^[a-z0-9._]+$#", $_POST['insta-username'])) {
                $_SESSION['message']['failure'] = "Username invalid !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['insta-username']) < 4 || strlen($_POST['insta-username']) > 40) {
                $_SESSION['message']['failure'] = "Username gotta have between 4 and 20 characters !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['height'])) {
                $_SESSION['message']['failure'] = "Fill the height input !";
                header("location:index.php");
                exit();
            } else if (!preg_match("#^[0-9]+$#", $_POST['height'])) {
                $_SESSION['message']['failure'] = "Height invalid !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['height']) < 3 || strlen($_POST['height']) > 3) {
                $_SESSION['message']['failure'] = "Height gotta have 3 characters only !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['weight'])) {
                $_SESSION['message']['failure'] = "Fill the weight input !";
                header("location:index.php");
                exit();
            } else if (!preg_match("#^[0-9]+$#", $_POST['weight'])) {
                $_SESSION['message']['failure'] = "Weight invalid !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['weight']) < 2 || strlen($_POST['weight']) > 2) {
                $_SESSION['message']['failure'] = "Weight gotta have 2 characters only !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['birthdate'])) {
                $_SESSION['message']['failure'] = "Fill the birth date input !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['birthdate']) < 8 || strlen($_POST['birthdate']) > 10) {
                $_SESSION['message']['failure'] = "Birth date gotta have 8 characters only !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['strong-foot'])) {
                $_SESSION['message']['failure'] = "Select a strong foot !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['position-1'])) {
                $_SESSION['message']['failure'] = "Select a position !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['position-2'])) {
                $_POST['position-2'] = "/";
            } else if (empty($_POST['position-3'])) {
                $_POST['position-3'] = "/";
            } else if (empty($_POST['position-4'])) {
                $_POST['position-4'] = "/";
            } else if (empty($_POST['championship']) || empty($_POST['championship-name'])) {
                $_SESSION['message']['failure'] = "Fill the championship country and name !";
                header("location:index.php");
                exit();
            } else if (strlen($_POST['championship']) + strlen($_POST['championship-name']) < 8 || strlen($_POST['championship']) + strlen($_POST['championship-name']) > 50) {
                $_SESSION['message']['failure'] = "Championship name gotta have between 8 and 50 characters !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['division'])) {
                $_SESSION['message']['failure'] = "Select a division !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['club'])) {
                $_SESSION['message']['failure'] = "Fill the club input !";
                header("location:index.php");
                exit();
            // } else if (!preg_match("#^[a-zA-Z0-9a-zéèàïêûüç'ù. -]+$#", $_POST['club'])) {
            //     $_SESSION['message']['failure'] = "Club name invalid !";
            //     header("location:index.php");
            //     exit();
            } else if (strlen($_POST['club']) < 5 || strlen($_POST['club']) > 50) {
                $_SESSION['message']['failure'] = "Club name gotta have between 5 and 50 characters !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['country-status'])) {
                $_SESSION['message']['failure'] = "Select a country status !";
                header("location:index.php");
                exit();
            } else if (empty($_POST['countries'])) {
                $_POST['countries'] = "Congo";
            } else {
                $query = "select * from players where playerFirstName = ? and playerLastName = ?";
                $data = $db_connect -> prepare($query);
                $data -> execute([$_POST['firstname'], $_POST['lastname']]);
                if ($data -> fetch()) {
                    $_SESSION['message']['failure'] = "That player already exists in the database !";
                    header("location:index.php");
                    exit();
                }
            }


            date_default_timezone_set("Africa/Brazzaville");
            // $photo = "";
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $username = $_POST['insta-username'];
            $height = $_POST['height'];
            $weight = $_POST['weight'];
            $birthdate = $_POST['birthdate'];
            $strongFoot = $_POST['strong-foot'];
            $position1 = $_POST['position-1'];
            $position2 = $_POST['position-2'];
            $position3 = $_POST['position-3'];
            $position4 = $_POST['position-4'];
            $championship = $_POST['championship'] . " " . $_POST['championship-name'];
            $division = $_POST['division'];
            $club = $_POST['club'];
            $status = $_POST['country-status'];
            $secondNationality = $_POST['countries'];
            $creationDateAndTime = date("y/m/d G:ia");
            $query = "insert into players values (null, '$firstname', '$lastname', '$username',
                                                    '$height', '$weight', '$birthdate', '$strongFoot',
                                                    '$position1', '$position2', '$position3', '$position4',
                                                    '$championship', '$division', '$club', '$status',
                                                    '$secondNationality', '$creationDateAndTime')";
            $db_connect -> exec($query);
            $_SESSION['message']['success'] = "Player registered successfully !";
            header("location:index.php");
            exit();                     
        }
    }
?>