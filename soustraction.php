<?php
// 1. INITIALISATION
    session_start();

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

// 3. TRAITEMENT
    if(isset($_POST['nbr1']) && isset($_POST['nbr2'])){
        if(is_numeric($_POST['nbr1']) && is_numeric($_POST['nbr2'])){
            $resultat = $_POST['nbr1'] - $_POST['nbr2'];
            $_SESSION['sessionSoustraction']['resultat'] = $resultat;
            $historiqueResultatsSou[] = $resultat;
            $_SESSION['sessionSoustraction']['historique'] = $historiqueResultatsSou;
            header('Location: ./soustraction.php');
            exit;
        }else{
            $resultat = "Erreur";
        };
    };

// 4. AFFICHAGE
    require "./includes/header.php";
?>

<form action="./soustraction.php" method="post">
    <label for="nbr2">Premier nombre</label>
    <input type="number" name="nbr1" step="any">

    <label for="nbr2">Second nombre</label>
    <input type="number" name="nbr2" step="any">

    <button type="submit">Calculer</button>

    Résultat = <?php echo $resultat ?>
    
    Historique: 
<?php 

foreach($historiqueResultatsSou as $valeur){
    echo $valeur . "\n";    
}

?>
</form>







<?php
    // DEBUG
    // var_dump($resultat);
    // var_dump($_POST);
    // var_dump($historiqueResultatsSou);
    // FIN DEBUG

    require "./includes/footer.php";
?>