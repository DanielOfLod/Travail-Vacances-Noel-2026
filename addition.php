<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    if(!isset($_SESSION['sessionAddition'])){
        $_SESSION['sessionAddition']['resultat'] = 0;
        $_SESSION['sessionAddition']['historique'] = [];
    };
    $title = "Addition";
    $nav = "addition";
    if(isset($_SESSION['sessionAddition']['resultat'])){
        $resultat = $_SESSION['sessionAddition']['resultat'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsAdd = [];
    if(isset($_SESSION['sessionAddition']['historique'])){
        $historiqueResultatsAdd = $_SESSION['sessionAddition']['historique'];
    };

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] + $_POST['nbr2'];
            $_SESSION['sessionAddition']['resultat'] = $resultat;
            $historiqueResultatsAdd[] = $resultat;
            $_SESSION['sessionAddition']['historique'] = $historiqueResultatsAdd;
            header('Location: ./addition.php');
            exit;
        }else{
            $resultat = "Erreur";
        };
    };

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<form action="./addition.php" method="post">
    <label for="nbr2">Premier nombre</label>
    <input type="number" name="nbr1" step="any">

    <label for="nbr2">Second nombre</label>
    <input type="number" name="nbr2" step="any">

    <button type="submit">Calculer</button>
    
    Résultat = <?php echo $resultat ?>

    Historique: 
<?php 

foreach($historiqueResultatsAdd as $valeur){
    echo $valeur . "\n";    
}

?>
</form>







<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsAdd);
    // FIN DEBUG

    require "./includes/footer.php";
?>