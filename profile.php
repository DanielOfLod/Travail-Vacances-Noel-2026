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

// 4. AFFICHAGE
    require "./includes/header.php";
    echo $message;
?>

<div>
    <img src="./images/logo_profile.svg" alt="Logo Profil">
</div>









<?php
    require "./includes/footer.php";

?>
