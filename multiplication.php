<?php
// 1. INITIALISATION
    session_start();
    if($_SESSION['connected'] == false){
        header("Location: ./login.php");
        exit;
    };


// 2. PREPARATION
    if(!isset($_SESSION['sessionMultiplication'])){
        $_SESSION['sessionMultiplication']['resultat'] = 0;
        $_SESSION['sessionMultiplication']['historique'] = [];
    };
    $title = "Multiplication";
    $nav = "multiplication";
    if(isset($_SESSION['sessionMultiplication']['resultat'])){
        $resultat = $_SESSION['sessionMultiplication']['resultat'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsMul = [];
    if(isset($_SESSION['sessionMultiplication']['historique'])){
        $historiqueResultatsMul = $_SESSION['sessionMultiplication']['historique'];
    };
    
    require "./functions/functionsMath.php";


// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = multiplication($_POST['nbr1'], $_POST['nbr2']);
            $_SESSION['sessionMultiplication']['resultat'] = $resultat;
            $historiqueResultatsMul[] = $resultat;
            $_SESSION['sessionMultiplication']['historique'] = $historiqueResultatsMul;
            $calcul = [
                'nom' => "multiplication",
                'signe' => "fois",
                'n1' => $_POST['nbr1'],
                'n2' => $_POST['nbr2'],
                'resultat' => $resultat
            ];
            $_SESSION['histProfile'][] = $calcul;
            $_SESSION['dernieresOperations'][$calcul['nom']] = $calcul;
            header('Location: ./multiplication.php');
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
        Multiplication
    </div>
    <form action="./multiplication.php" method="post">
        <input type="number" name="nbr1" step="any">
        <img src="./images/Multiply_sign.svg" alt="Signe multiplication" class="imageOperation">
        <input type="number" name="nbr2" step="any">

        <button type="submit">Calculer</button>

        <div class="affichage">
                        <p class="histCalc">Résultat <img src="./images/Equal_sign.svg" alt="Signe 'égal'" class="signeEgal"> <?php echo $resultat ?> </p> 
            <br>
            <p class="histCalc">Historique:</p>
            <?php 
                foreach($historiqueResultatsMul as $valeur){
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
    // var_dump($historiqueResultatsMul);
    // FIN DEBUG

    require "./includes/footer.php";
?>