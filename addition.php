<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Addition";
    $nav = "addition";
    if(isset($_SESSION['resultatAdd'])){
        $resultat = $_SESSION['resultatAdd'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsAdd = [];
    if(isset($_SESSION['historiqueResultatsAdd'])){
        $historiqueResultatsAdd = $_SESSION['historiqueResultatsAdd'];
    };

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] + $_POST['nbr2'];
            $_SESSION['resultatAdd'] = $resultat;
            $historiqueResultatsAdd[] = $resultat;
            $_SESSION['historiqueResultatsAdd'] = $historiqueResultatsAdd;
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

foreach($historiqueResultatsAdd as $valeur){
    echo $valeur . "\n";    
}

?>
</form>

Résultat = <?php echo $resultat ?>






<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsAdd);
    // FIN DEBUG

    require "./includes/footer.php";
?>