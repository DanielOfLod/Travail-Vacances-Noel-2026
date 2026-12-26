<?php
    session_start();
    $title = "DEBUG";



    // AFFICHAGE
    require "./includes/header.php";
?>

Session de Addition:
<?php
    var_dump($_SESSION);
?>








<?php
    require "./includes/footer.php";

?>