<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Addition";
    $nav = "addition";
    if(isset($_SESSION['resultatAddition'])){
        $resultat = $_SESSION['resultatAddition'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsAddition = [];
    if(isset($_SESSION['historiqueResultatsAddition'])){
        $historiqueResultatsAddition = $_SESSION['historiqueResultatsAddition'];
    };

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] + $_POST['nbr2'];
            $_SESSION['resultatAddition'] = $resultat;
            $historiqueResultatsAddition[] = $resultat;
            $_SESSION['historiqueResultatsAddition'] = $historiqueResultatsAddition;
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
    <input type="number" name="nbr1">

    <label for="nbr2">Second nombre</label>
    <input type="number" name="nbr2">

    <button type="submit">Calculer</button>

    Historique: 
<?php 

foreach($historiqueResultatsAddition as $valeur){
    echo $valeur . "\n";    
}

?>
</form>

Résultat = <?php echo $resultat ?>






<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsAddition);
    // FIN DEBUG

    require "./includes/footer.php";
?>