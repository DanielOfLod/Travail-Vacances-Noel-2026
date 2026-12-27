<?php
    session_start();
    $title = "DEBUG";
    $nav = "sessionActuelle";


    // AFFICHAGE
    require "./includes/header.php";
?>

Session de Addition:
<fieldset>
    <?php
        var_dump($_SESSION['sessionAddition']['resultat']);
        var_dump($_SESSION['sessionAddition']['historique']);
    ?>
</fieldset>

Session de Soustraction:
<fieldset>
    <?php
        var_dump($_SESSION['sessionSoustraction']['resultat']);
        var_dump($_SESSION['sessionSoustraction']['historique']);
    ?>
</fieldset>








<?php
    require "./includes/footer.php";

?>