<?php
    session_start();
    $title = "DEBUG";
    $nav = "sessionActuelle";


    // AFFICHAGE
    require "./includes/header.php";
?>

<div class="sessionActuelle">

    Session de Addition:
    <fieldset>
        <?php
            if(isset($_SESSION['sessionAddition']['historique'])){
                var_dump($_SESSION['sessionAddition']['resultat']);
                var_dump($_SESSION['sessionAddition']['historique']);
            }else{
                echo "Vide pour le moment";
            };
        ?>
    </fieldset>
    <br>

</div>


<div class="sessionActuelle">

    Session de Soustraction:
    <fieldset>
        <?php
            if(isset($_SESSION['sessionSoustraction'])){
                var_dump($_SESSION['sessionSoustraction']['resultat']);
                var_dump($_SESSION['sessionSoustraction']['historique']);
            }else{
                echo "Vide pour le moment";
            };
        ?>
    </fieldset>
    <br>

</div>


<div class="sessionActuelle">

    Session de Multiplication:
    <fieldset>
        <?php
            if(isset($_SESSION['sessionMultiplication'])){
                var_dump($_SESSION['sessionMultiplication']['resultat']);
                var_dump($_SESSION['sessionMultiplication']['historique']);
            }else{
                echo "Vide pour le moment";
            };
        ?>
    </fieldset>
    <br>

</div>


<div class="sessionActuelle">

    Session de Division:
    <fieldset>
        <?php
            if(isset($_SESSION['sessionDivision'])){
                var_dump($_SESSION['sessionDivision']['resultat']);
                var_dump($_SESSION['sessionDivision']['historique']);
            }else{
                echo "Vide pour le moment";
            };
        ?>
    </fieldset>

</div>




<?php
    require "./includes/footer.php";

?>