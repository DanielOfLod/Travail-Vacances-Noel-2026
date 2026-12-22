<?php
    session_start();
    $title = "Login";
    $nav = "login";
    require "./includes/header.php";
    $message = "";

    if(isset($_POST['nomUtilisateur']) && isset($_POST['motDePasse'])){
        if($_POST['nomUtilisateur'] == $_SESSION['nom'])
    }else{
        $message = "Aucun compte à ce nom"
    }

?>

<form action="./profile.php" method="post">
    <label for="nomUtilisateur">Nom d'utilisateur</label>
    <input type="text" class="formInput" placeholder="Doit contenir entre 4 et 18 caractères" name="nomUtilisateur">

    <label for="email">Email</label>
    <input type="email" class="formInput" placeholder="exemple@email.com">

    <label for="motDePasse">Choisissez un mot de passe</label>
    <input type="password" class="formInput" placeholder="Doit contenir au moins un chiffre et un caractère spécial" name="motDePasse">
    
    <label for="confirmerMotDePasse">Confirmez votre un mot de passe</label>
    <input type="password" class="formInput" placeholder="Notez à nouveau le mot de passe choisi" name="confirmerMotDePasse">

</form>

