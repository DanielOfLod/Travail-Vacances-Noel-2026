<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Mon Profile";
    $nav = "profile";
    $message = "";

// 3. TRAITEMENT
    if(!isset($_SESSION['connected'])){
        $_SESSION['connected'] = false;
    };
    if($_SESSION['connected'] == true){
        $message = "Bienvenue " . $_SESSION['nomUtilisateur'] . "!";
    }else{
        header("Location: ./login.php");
        exit;
    };

    require "./functions/functionsMath.php";
    

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<div class="profileInfos">

    <div class="partieHaut">

    </div>
    <div class="partieBas">
        <div class="profileCardLogo">
            <img src="./images/logo_profile.svg" alt="Logo Profile">
        </div>
        <h3> <?php echo $_SESSION['nomUtilisateur'] ?> </h3>
        <p>
            <?php 
                echo $message;
            ?>
        </p>
        <div class="profileCardHist">
            <h4>- Nombre de calculs effectués: <?php echo $_SESSION['compteurOperations'] ?> </h4>
            <br>
            <?php if($_SESSION['nbrBlasph'] > 0){ ?>
                <h4>- A tenté de diviser par zéro: <span style="font-size: 1.5rem; color: #ff0800";><?php echo $_SESSION['nbrBlasph'] ?> fois</span>, pas bien! </h4>
            <?php }; ?>
            <br>
            <?php
                if(isset($_SESSION['dernieresOperations'])){
                    foreach($_SESSION['dernieresOperations'] as $operation){
                        echo "Votre dernière " . $operation['nom'] . " faite est :" ;
                        ?> <br> <?php
                        echo $operation['n1'] . " " . $operation['signe'] . " " . $operation['n2'] . " donne " . $operation['resultat'];
                        ?> <br><br><?php
                    };
                };
            ?>
            <h4>Historique:</h4>
            <table>
                <tr>
                    <th>Opération</th>
                    <th>Nombre 1</th>
                    <th>Nombre 2</th>
                    <th>Résultat</th>
                </tr>
                <?php
                    if(isset($_SESSION['histProfile'])){
                        foreach($_SESSION['histProfile'] as $calcul){ ?>
                        <tr>
                            <td><?php echo $calcul['nom']; ?></td>
                            <td><?php echo $calcul['n1']; ?></td>
                            <td><?php echo $calcul['n2']; ?></td>
                            <td><?php echo $calcul['resultat']; ?></td>
                        </tr>
                <?php }; }; ?> 
            </table>
        </div>
    </div>
</div>









<?php
    require "./includes/footer.php";

?>
