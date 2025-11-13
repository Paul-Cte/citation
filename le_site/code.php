<?php   
    require_once 'connexionbdd.php';

    $sql1 = "SELECT count(*) as total FROM citation";
    $min = 1;
    $maxresult = $conn->query($sql1);
    $maxrow = $maxresult->fetch_assoc();
    $max = $maxrow['total']; //le total viens du as total de la requete
    $numero = rand($min,$max);
    $sql2= "SELECT texte FROM citation WHERE id=$numero";
    $requete = $conn->query($sql2);

    if($requete && $requete->num_rows>0){
        $affichage= $requete->fetch_assoc();
        echo "<p>".$affichage['texte']."</p>";
    }

?>