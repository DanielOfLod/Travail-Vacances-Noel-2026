<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Addition";
    $nav = "addition";
    $resultat = "0";

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_int($_POST['nbr1']) && is_int($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] + $_POST['nbr2'];
        }else{
            $resultat = "Erreur";
        };
    };

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<form action="./addition.php" method="post">
    <label for="nbr2">Premier nombre</label>
    <input type="number" name="nbr1">

    <label for="nbr2">Second nombre</label>
    <input type="number" name="nbr2">

    <button type="submit"></button>
</form>

Résultat = <?php $resultat ?>




<?php
    // DEBUG
    var_dump($resultat);
    var_dump($_POST);

    // FIN DEBUG
    require "./includes/footer.php";
?>