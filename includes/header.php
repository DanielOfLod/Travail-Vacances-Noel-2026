<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <title> <?php echo $title ?> </title>
    
    <!-- TRAITEMENT PHP -->
    <?php
        if(!isset($_SESSION['connected'])){
            $_SESSION['connected'] = false;
        };
        if(!isset($_SESSION['nbrBlasph'])){
            $_SESSION['nbrBlasph'] = 0;
        }
    ?>
    
</head>
<body>
    <header>
        <div class="hdr">
            <div class="logo">
                <img src="./images/Logo_pi.jpg" alt="Logo Pi">
            </div>
            <nav>
                <a href="./index.php" class="<?php if ($nav === "accueil"): ?>active<?php endif; ?>">Accueil</a>
                    <?php
                        if($_SESSION['connected'] == false){
                            ?>
                            <a href="./login.php" class="<?php if ($nav === "login"): ?>active<?php endif; ?>">Login</a>
                            <?php
                        };
                    ?>
                    <?php
                        if($_SESSION['connected'] == true){
                            ?>
                            <a href="./logout.php" class="<?php if ($nav === "logout"): ?>active<?php endif; ?>">Logout</a>
                            <?php
                        };
                    ?>
                <a href="./profile.php" class="<?php if ($nav === "profile"): ?>active<?php endif; if($_SESSION['connected'] == false): ?>nonConnected<?php endif; ?>">Profile</a>
                
                <?php if($_SESSION['connected'] == true){ ?>
                    <div class="menuCalc">
                        <button> <a> <strong>Calculatrice</strong></a> </button>
                        <div class="sousMenu">
                            <a href="./addition.php" class="<?php if ($nav === "addition"): ?>active<?php endif; ?>">Addition</a>
                            <a href="./soustraction.php" class="<?php if ($nav === "soustraction"): ?>active<?php endif; ?>">Soustraction</a>
                            <a href="./multiplication.php" class="<?php if ($nav === "multiplication"): ?>active<?php endif; ?>">Multiplication</a>
                            <a href="./division.php" class="<?php if ($nav === "division"): ?>active<?php endif; ?>">Division</a>
                        </div>
                    </div>
                <?php }; ?>
                
                <a href="./sessionActuelle.php" class="<?php if ($nav === "sessionActuelle"): ?>active<?php endif; ?>">Session Actuelle</a>
                <a href="./resetSessions.php" class="<?php if ($nav === "resetSessions"): ?>active<?php endif; ?>">Reset Sessions</a>
            </nav>
        </div>
    </header>


