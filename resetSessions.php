<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "RESET";
    $nav = "resetSessions";
    $message = "";

// 3. TRAITEMENT
    if(isset($_POST['btnSessionsReset'])){
        session_destroy();
        $message = "Sessions effacées avec succès!";
    };

// 4. AFFICHAGE
    require "./includes/header.php";

?>


<div class="resetSessionsCard">

    <div class="card">

        <form action="./resetSessions.php" method="post">
            Voulez-vous effacer toutes les sessions en cours?
            <button name="btnSessionsReset">Supprimer sessions</button>
        </form>

    </div>

    <div class="messageReset">

        <?php 
            if($message != ""){ ?>
                <dialog open>
                    <?php echo $message; ?>
                    <form method="dialog">
                        <button>OK</button>
                    </form>
                </dialog>
            <?php
            };
        ?>

    </div>

</div>







<?php
    require "./includes/footer.php";

    // Placé ici pour avoir la page en fond du message, sinon le fond est tout noir.

?>