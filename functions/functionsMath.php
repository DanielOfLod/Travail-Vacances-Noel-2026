<?php

// VARIABLES
if(!isset($_SESSION['compteurOperations'])){
    $_SESSION['compteurOperations'] = 0;
}

// FONCTIONS
function addition($a, $b){
    $_SESSION['compteurOperations']++;
    return $a + $b;
}

function soustraction($a, $b){
    $_SESSION['compteurOperations']++;
    return $a - $b;
}

function multiplication($a, $b){
    $_SESSION['compteurOperations']++;
    return $a * $b;
}

function division($a, $b){
    $_SESSION['compteurOperations']++;
    return $a / $b;
}

?>