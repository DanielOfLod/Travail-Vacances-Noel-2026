<?php
// 1. INITIALISATION
    session_start();

// 2.PREPARATION
    $title = "Logout";
    $nav = "logout";

// 3. TRAITEMENT
    if(!isset($_SESSION['connected'])){
        $_SESSION['connected'] = false;
    };
    if($_SESSION['connected'] == false){
        header("Location: ./login.php");
        exit;
    };
    if(isset($_POST['btnDeconnexion'])){
        $_SESSION['connected'] = false;
        header("Location: ./login.php");
        exit;
    };

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<div class="logoutForm">
    <form action="./logout.php" method="post">
        Se déconnecter?
        <button type="submit" name="btnDeconnexion">Déconnecter</button>
    </form>
</div>










<?php 
    require "./includes/footer.php";
?>