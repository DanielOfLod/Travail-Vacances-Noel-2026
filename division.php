<?php
// 1. INITIALISATION
    session_start();
    if($_SESSION['connected'] == false){
        header("Location: ./login.php");
        exit;
    };


// 2. PREPARATION
    $title = "Division";
    $nav = "division";
    if(!isset($_SESSION['sessionDivision'])){
        $_SESSION['sessionDivision']['resultat'] = 0;
        $_SESSION['sessionDivision']['historique'] = [];
    };
    if(!isset($_SESSION['gifDivPar0'])){
        $_SESSION['gifDivPar0'] = false;
    };
    if(isset($_SESSION['sessionDivision']['resultat'])){
        $resultat = $_SESSION['sessionDivision']['resultat'];
    }else{
        $resultat = 0;
    };
    $historiqueResultatsDiv = [];
    if(isset($_SESSION['sessionDivision']['historique'])){
        $historiqueResultatsDiv = $_SESSION['sessionDivision']['historique'];
    };

    require "./functions/functionsMath.php";


// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            if($_POST['nbr2'] != 0){
                $resultat = division($_POST['nbr1'], $_POST['nbr2']);
                $_SESSION['sessionDivision']['resultat'] = $resultat;
                $historiqueResultatsDiv[] = $resultat;
                $_SESSION['gifDivPar0'] = false;
                $_SESSION['sessionDivision']['historique'] = $historiqueResultatsDiv;
                $calcul = [
                    'nom' => "division",
                    'signe' => "divisé par",
                    'n1' => $_POST['nbr1'],
                    'n2' => $_POST['nbr2'],
                    'resultat' => $resultat
                ];
                $_SESSION['histProfile'][] = $calcul;
                $_SESSION['dernieresOperations'][$calcul['nom']] = $calcul;
                header('Location: ./division.php');
                exit;
            }else{
                $_SESSION['nbrBlasph']++;
                $resultat = "Malheur à celui dont le coeur désire diviser par 0!";
                $_SESSION['sessionDivision']['resultat'] = $resultat;
                $historiqueResultatsDiv[] = "Blasphème";
                $_SESSION['sessionDivision']['historique'] = $historiqueResultatsDiv;
                $_SESSION['gifDivPar0'] = true;
                $calcul = [
                    'nom' => "division",
                    'signe' => "divisé par",
                    'n1' => $_POST['nbr1'],
                    'n2' => $_POST['nbr2'],
                    'resultat' => "Impossible"
                ];
                $_SESSION['histProfile'][] = $calcul;
                $_SESSION['dernieresOperations'][$calcul['nom']] = $calcul;
                header('Location: ./division.php');
                exit;
            };
        }else{
            $resultat = "Erreur";
        };
    };


// 4. AFFICHAGE
    require "./includes/header.php";
?>

<div class="calculateurs">
    <div class="barre">
        Division
    </div>
    <form action="./division.php" method="post">
        <input type="number" name="nbr1" step="any">
        <img src="./images/Divide_sign.svg" alt="Signe division" class="imageOperation">
        <input type="number" name="nbr2" step="any">

        <button type="submit">Calculer</button>

        <div class="affichage">
            <p class="histCalc">Résultat <img src="./images/Equal_sign.svg" alt="Signe 'égal'" class="signeEgal"> <?php echo $resultat ?> </p>
            <br>
            <?php 
                if($_SESSION['gifDivPar0'] == true){
                    ?> <img src="./images/priest.gif" alt="Gif de prêtre" class="imgPretre"> <?php
                }
            ?>
            <p class="histCalc">Historique:</p>
            <?php 
                foreach($historiqueResultatsDiv as $valeur){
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
    // var_dump($historiqueResultatsDiv);
    // FIN DEBUG

    require "./includes/footer.php";
?>