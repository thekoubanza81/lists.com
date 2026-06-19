<?php
    require('functions.php');
    connectDatabase();
    session_start();
    require('./program-files/code/php/insert-player.php');
    require('./program-files/code/php/update-player.php');
    require('./program-files/code/php/delete-player.php');
    require('./program-files/code/php/select-player.php');
?>
<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]>      <html class="no-js"> <!--<![endif]-->
<html>
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Congo players</title>
    </head>
    <body>
        <!--[if lt IE 7]>
            <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="#">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        <?php require('./program-files/code/html/header.html') ?>
        <section>
            <div class="left">
                <h2>Liste des joueurs</h2>
                <div class="table">
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Instagram</th>
                            <th>Taille</th>
                            <th>Poids</th>
                            <th>Date de naissance</th>
                            <th>Age</th>
                            <th>Pied fort</th>
                            <th>Position</th>
                            <th>Position secondaire</th>
                            <th>Autre position</th>
                            <th>Position 4</th>
                            <th>Championnat</th>
                            <th>Division</th>
                            <th>Club</th>
                            <th>Statut</th>
                            <th>Seconde nationalité</th>
                            <th>Date d'enregistrement</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from players order by championshipDivision asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                        <tr>
                                            <td class="pencil"><a href="?playerId=<?=$item[0]?>">&#9998;</a></td>
                                            <td><?=$item[0]?></td>
                                            <td class="small-width"><?=$item[1]?></td>
                                            <td><?=$item[2]?></td>
                                            <td><a href="https://www.instagram.com/<?=$item[3]?>" target="_blank">@<?=$item[3]?></a></td>
                                            <td><?=$item[4]?> cm</td>
                                            <td><?=$item[5]?> kg</td>
                                            <td><?=$item[6]?></td>
                                            <td><?php
                                                // $year = ;
                                            ?></td>
                                            <td><?=$item[7]?></td>
                                            <td><?=$item[8]?></td>
                                            <td><?=$item[9]?></td>
                                            <td><?=$item[10]?></td>
                                            <td><?=$item[11]?></td>
                                            <td><?=$item[12]?></td>
                                            <td><?=$item[13]?></td>
                                            <td><?=$item[14]?></td>
                                            <td><?=$item[15]?></td>
                                            <td><?=$item[16]?></td>
                                            <td><?=$item[17]?></td>
                                        </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>




            <div class="right">
                <h2>Enregistrer un joueur</h2>
                <div class="form">
                    <form action="" method="post">
                        <?php if (isset($_SESSION['message'])): ?>
                            <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                <div class="message">
                                    <div class="form-message <?=$type?>"><span><?=$value?></span></div>
                                    <div class="close-form-message" onclick="this.parentElement.remove();">&#10006;</div>
                                </div>
                            <?php endforeach; ?>
                            <?php unset($_SESSION['message']); ?>
                        <?php endif; ?>
                        <!-- <div class="message">
                            <div class="form-message failure">This is a message !</div>
                            <div class="close-form-message" onclick="this.parentElement.remove();">&#10006;</div>
                        </div> -->
                        <!-- <input type="file" name="photo" id=""><br> -->
                        <input type="text" name="firstname" id="" value="<?=$firstname?>" placeholder="prénom"><br>
                        <input type="text" name="lastname" id="" value="<?=$lastname?>" placeholder="nom"><br>
                        <input type="text" name="insta-username" id=""value="<?=$username?>" placeholder="nom d'utilisateur instagram (Ex : makoums)"><br>
                        <input type="number" name="height" id="" value="<?=$height?>" placeholder="taille"><br>
                        <input type="number" name="weight" id="" value="<?=$weight?>" placeholder="poids"><br>
                        <input type="date" name="birthdate" id="" value="<?=$birthdate?>" min="1980-01-01" max="2008-01-01"><br>
                        <select name="strong-foot" id="">
                            <option value="" disabled selected hidden>pied fort</option>
                            <option value="Droit">Droit</option>
                            <option value="Gauche">Gauche</option>
                        </select><br>
                        <?php require('./program-files/code/html/select-positions-1.html'); ?><br>
                        <?php require('./program-files/code/html/select-positions-2.html'); ?><br>
                        <?php require('./program-files/code/html/select-positions-3.html'); ?><br>
                        <?php require('./program-files/code/html/select-positions-4.html'); ?><br>
                        <div class="lign">
                            <?php require('./program-files/code/html/select-championship.html') ?>
                            <input type="text" name="championship-name" id="" placeholder="nom du championnat">
                        </div>
                        <select name="division" id="">
                            <option value="" disabled selected hidden>division</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4">D4</option>
                            <option value="D5">D5</option>
                            <option value="D6">D6</option>
                            <option value="D7">D7</option>
                        </select><br>
                        <input type="text" name="club" value="<?=$club?>" id="" placeholder="nom du club"><br>
                        <select name="country-status" id="">
                            <option value="" disabled selected hidden>status de nationalité</option>
                            <option value="Congolais">Congolais</option>
                            <option value="Binational">Binational</option>
                        </select><br>
                        <?php require('./program-files/code/html/select-countries.html') ?><br>
                        <input type="submit" name="insert" value="Submit"> <input type="submit" name="update" value="Modify"> <input type="submit" name="delete" value="Delete">
                    </form>
                </div>
            </div>
        </section>
        <!-- <?php require('./program-files/code/html/select-countries.html') ?> -->
        <script src="" async defer></script>
    </body>
</html>