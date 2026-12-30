<?php
    session_start();
    $title = "Accueil";
    $nav = "accueil";
    require "./includes/header.php";
?>

<div id="accueil">
    <img src="./images/BG_accueil.png" alt="Image de fond d'accueil">
    <h1>Calculateur en ligne</h1>
    <h3>
        "Il est impossible d'être mathématicien sans être poète dans l'âme"
        <br>
        <br>
        <p>
            - Sofja Kowalewskaya, mathématicienne Russe
        </p>
    </h3>
    <img src="./images/Sofja_Wassiljewna_Kowalewskaja.jpg" alt="Photo de Sofja Wassiljewna Kowalewskaya, 1880">
</div>


<!-- POUR DEVELOPPEMENT -->













<?php 
    require "./includes/footer.php"
?>