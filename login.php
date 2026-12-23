<?php
    session_start();
    // DEBUG
    var_dump($_POST);
    var_dump($_SESSION);

    $title = "Login";
    $nav = "login";
    require "./includes/header.php";
    $message = "";

    // OUTILS DEV
    $_SESSION['nomUtilisateur'] = "Daniel";
    $_SESSION['motDePasse'] = "123";


    if(isset($_POST['nomUtilisateur']) && isset($_POST['motDePasse'])){
        if($_POST['nomUtilisateur'] == $_SESSION['nomUtilisateur'] && $_POST['motDePasse'] == $_SESSION['motDePasse']){
            $_SESSION['connected'] = (bool) 1;
            header("index.php");
            exit;
        }else{
            $message = "Nom d'utilisateur ou mot de passe incorrects";
        };
    };

?>

<form action="./index.php" method="post">
    <label for="nomUtilisateur">Nom d'utilisateur</label>
    <input type="text" class="loginUser" placeholder="Inserez votre nom utilisateur" name="nomUtilisateur">

    <label for="motDePasse">Mot de passe</label>
    <input type="password" class="loginMDP" placeholder="Mot de passe" name="motDePasse">

    <button type="submit" class="loginbBtnSubmit">Se Connecter</button>

    <?php
        echo $message;
    ?>

</form>

