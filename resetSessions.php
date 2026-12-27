<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "RESET";
    $nav = "resetSessions";

// 3. TRAITEMENT

// 4. AFFICHAGE
    require "./includes/header.php";
?>


<form action="./resetSessions.php" method="post">
    Voulez-vous effacer toutes les sessions en cours?
    <button name="btnSessionsReset">Supprimer sessions</button>
</form>









<?php
    require "./includes/footer.php";

    // Placé ici pour avoir la page en fond du message, sinon le fond est tout noir.
    if(isset($_POST['btnSessionsReset'])){
        session_destroy();
        echo '<script> alert("Sessions effacées avec succès!") </script>';
    };
?>