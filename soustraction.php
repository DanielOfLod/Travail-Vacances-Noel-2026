<?php
// 1. INITIALISATION
    session_start();
    if($_SESSION['connected'] == false){
        header("Location: ./login.php");
        exit;
    };


// 2. PREPARATION
    if(!isset($_SESSION['sessionSoustraction'])){
        $_SESSION['sessionSoustraction']['resultat'] = 0;
        $_SESSION['sessionSoustraction']['historique'] = [];
    };
    $title = "Soustraction";
    $nav = "soustraction";
    if(isset($_SESSION['sessionSoustraction']['resultat'])){
        $resultat = $_SESSION['sessionSoustraction']['resultat'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsSou = [];
    if(isset($_SESSION['sessionSoustraction']['historique'])){
        $historiqueResultatsSou = $_SESSION['sessionSoustraction']['historique'];
    };
    
    require "./functions/functionsMath.php";


// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = soustraction($_POST['nbr1'], $_POST['nbr2']);
            $_SESSION['sessionSoustraction']['resultat'] = $resultat;
            $historiqueResultatsSou[] = $resultat;
            $_SESSION['sessionSoustraction']['historique'] = $historiqueResultatsSou;
            $calcul = [
                'nom' => "soustraction",
                'signe' => "moins",
                'n1' => $_POST['nbr1'],
                'n2' => $_POST['nbr2'],
                'resultat' => $resultat
            ];
            $_SESSION['histProfile'][] = $calcul;
            $_SESSION['dernieresOperations'][$calcul['nom']] = $calcul;
            header('Location: ./soustraction.php');
            exit;
        }else{
            $resultat = "Erreur";
        };
    };


// 4. AFFICHAGE
    require "./includes/header.php";
?>

<div class="calculateurs">
    <div class="barre">
        Soustraction
    </div>
    <form action="./soustraction.php" method="post">
        <input type="number" name="nbr1" step="any">
        <img src="./images/Minus_sign.svg" alt="Signe soustraction" class="imageOperation">
        <input type="number" name="nbr2" step="any">

        <button type="submit">Calculer</button>

        <div class="affichage">
                        <p class="histCalc">Résultat <img src="./images/Equal_sign.svg" alt="Signe 'égal'" class="signeEgal"> <?php echo $resultat ?> </p>
            <br>
            <p class="histCalc">Historique:</p>
            <?php 
                foreach($historiqueResultatsSou as $valeur){
                    echo $valeur . "\n";    
                    ?> <br> <?php
                }
            ?>
        </div>

    </form>
</div>






<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsSou);
    // FIN DEBUG

    require "./includes/footer.php";
?>