<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Multiplication";
    $nav = "multiplication";
    if(isset($_SESSION['resultatMultiplication'])){
        $resultat = $_SESSION['resultatMultiplication'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsMultiplication = [];
    if(isset($_SESSION['historiqueResultatsMultiplication'])){
        $historiqueResultatsMultiplication = $_SESSION['historiqueResultatsMultiplication'];
    };

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] + $_POST['nbr2'];
            $_SESSION['resultatMultiplication'] = $resultat;
            $historiqueResultatsMultiplication[] = $resultat;
            $_SESSION['historiqueResultatsMultiplication'] = $historiqueResultatsMultiplication;
            header('Location: ./multiplication.php');
            exit;
        }else{
            $resultat = "Erreur";
        };
    };

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<form action="./multiplication.php" method="post">
    <label for="nbr2">Premier nombre</label>
    <input type="number" name="nbr1">

    <label for="nbr2">Second nombre</label>
    <input type="number" name="nbr2">

    <button type="submit">Calculer</button>

    Historique: 
<?php 

foreach($historiqueResultatsMultiplication as $valeur){
    echo $valeur . "\n";    
}

?>
</form>

Résultat = <?php echo $resultat ?>






<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsMultiplication);
    // FIN DEBUG

    require "./includes/footer.php";
?>