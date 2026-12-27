<?php
// 1. INITIALISATION
    session_start();

// 2. PREPARATION
    $title = "Multiplication";
    $nav = "multiplication";
    if(isset($_SESSION['resultatMul'])){
        $resultat = $_SESSION['resultatMul'];
    }else{
        $resultat = 0;
    }
    $historiqueResultatsMul = [];
    if(isset($_SESSION['historiqueResultatsMul'])){
        $historiqueResultatsMul = $_SESSION['historiqueResultatsMul'];
    };

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] * $_POST['nbr2'];
            $_SESSION['resultatMul'] = $resultat;
            $historiqueResultatsMul[] = $resultat;
            $_SESSION['historiqueResultatsMul'] = $historiqueResultatsMul;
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

    Résultat = <?php echo $resultat ?>
    
    Historique: 
<?php 

foreach($historiqueResultatsMul as $valeur){
    echo $valeur . "\n";    
}

?>
</form>







<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsMul);
    // FIN DEBUG

    require "./includes/footer.php";
?>