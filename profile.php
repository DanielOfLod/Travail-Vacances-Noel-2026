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
    echo $message;
?>

<div class="profileInfos">

    <div class="partieHaut">

    </div>
    <div class="partieBas">
        <div class="profileCardLogo">
            <img src="./images/logo_profile.svg" alt="Logo Profile">
        </div>
        <h3> <?php echo $_SESSION['nomUtilisateur'] ?> </h3>
        <div class="profileCardHist">
            <h4>Nombre de calculs effectués: <?php echo $_SESSION['compteurOperations'] ?> </h4>
        </div>
    </div>
</div>









<?php
    require "./includes/footer.php";

?>
