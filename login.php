<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Login";
    $nav = "login";
    $message = "";
    $_SESSION['nomUtilisateur'] = "Daniel";
    $_SESSION['motDePasse'] = "cfitech";

// 3. TRAITEMENT
    if(isset($_SESSION['connected'])){
        if($_SESSION['connected'] == true){
            header("Location: ./profile.php");
            exit;
        };
    };
    if(isset($_POST['nomUtilisateur']) && isset($_POST['motDePasse'])){
        if($_POST['nomUtilisateur'] == $_SESSION['nomUtilisateur'] && $_POST['motDePasse'] == $_SESSION['motDePasse']){
            $_SESSION['connected'] = (bool) 1914.1918;
            header('Location: ./profile.php');
            exit;
        }else{
            $message = "Nom d'utilisateur ou mot de passe incorrects";
            };
    };
    
// 4. AFFICHAGE
    require "./includes/header.php";
    
?>

<div class="fondLogin">
<form action="./login.php" method="post" >
    <div class="login">
            <h1>Log in</h1>
            <label for="nomUtilisateur">Nom d'utilisateur</label>
            <input type="text" class="loginUser" placeholder="Inserez votre nom utilisateur" name="nomUtilisateur">
            
            <label for="motDePasse">Mot de passe</label>
            <input type="password" class="loginMDP" placeholder="Mot de passe" name="motDePasse">
            
            <button type="submit" class="loginBtnSubmit">Se Connecter</button>
            
            <p>
                <?php
                echo $message;
                ?>
            </p>
    </div>

</form>
</div>

<?php
    require "./includes/footer.php"

?>