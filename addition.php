<?php
// 1. INITIALISATION
    session_start();
    if($_SESSION['connected'] == false){
        header("Location: ./login.php");
        exit;
    };


// 2. PREPARATION
    if(!isset($_SESSION['sessionAddition'])){
        $_SESSION['sessionAddition']['resultat'] = 0;
        $_SESSION['sessionAddition']['historique'] = [];
    };
    $title = "Addition";
    $nav = "addition";
    if(!isset($_SESSION['histProfileAdd'])){
        $_SESSION['histProfileAdd'] = [];
    };
    if(!isset($_SESSION['histProfile'])){
        $_SESSION['histProfile'] = [];
    };
    if(isset($_SESSION['sessionAddition']['resultat'])){
        $resultat = $_SESSION['sessionAddition']['resultat'];

    }else{
        $resultat = 0;
    };


    $historiqueResultatsAdd = [];
    if(isset($_SESSION['sessionAddition']['historique'])){
        $historiqueResultatsAdd = $_SESSION['sessionAddition']['historique'];
    };

    require "./functions/functionsMath.php";


// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = addition($_POST['nbr1'], $_POST['nbr2']);
            $_SESSION['sessionAddition']['resultat'] = $resultat;
            $historiqueResultatsAdd[] = $resultat;
            $_SESSION['sessionAddition']['historique'] = $historiqueResultatsAdd;
            $calcul = [
                'nom' => "addition",
                'signe' => "plus",
                'n1' => $_POST['nbr1'],
                'n2' => $_POST['nbr2'],
                'resultat' => $resultat
            ];
            $_SESSION['histProfile'][] = $calcul;
            $_SESSION['dernieresOperations'][$calcul['nom']] = $calcul;
            header('Location: ./addition.php');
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
        Addition
    </div>
    <form action="./addition.php" method="post">
        <input type="number" name="nbr1" step="any">
        <img src="./images/Plus_sign.svg" alt="Signe addition" class="imageOperation">
        <input type="number" name="nbr2" step="any">

        <button type="submit">Calculer</button>

        <div class="affichage">
                        <p class="histCalc">Résultat <img src="./images/Equal_sign.svg" alt="Signe 'égal'" class="signeEgal"> <?php echo $resultat; ?> </p>
            <br>
            <p class="histCalc">Historique:</p>
            <?php 
                foreach($historiqueResultatsAdd as $valeur){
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
    // var_dump($historiqueResultatsAdd);
    // FIN DEBUG

    require "./includes/footer.php";
?>