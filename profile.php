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
        <p>
            <?php 
                echo $message;
            ?>
        </p>
        <h3> <?php echo $_SESSION['nomUtilisateur'] ?> </h3>
        <div class="profileCardHist">
            <h4>- Nombre de calculs effectués: <?php echo $_SESSION['compteurOperations'] ?> </h4>
            <br>
            <?php if($_SESSION['nbrBlasph'] > 0){ ?>
                <h4>- A tenté de diviser par "0": <span style="font-size: 1.5rem; color: #ff0800";><?php echo $_SESSION['nbrBlasph'] ?> fois</span>, pas bien! </h4>
            <?php }; ?>
            <?php
                if(isset($_SESSION['dernieresOperations'])){
                    foreach($_SESSION['dernieresOperations'] as $operation){
                        echo "Votre dernière " . $operation['nom'] . " faite est : " . $operation['n1'] . " " . $operation['signe'] . " " . $operation['n2'] . " donne " . $operation['resultat'];
                        ?> <br><br><?php
                    };
                };
            ?>
            <h4>Historique:</h4>

        </div>
    </div>
</div>









<?php
    require "./includes/footer.php";

?>
