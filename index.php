<?php
include_once 'header.php';
?>


<?php

include_once 'footer.php';

//7) Assigner à une variable $yoann, le tableau suivant [12, 15, 8, 6, 20, 19]
$yoann = [12, 15, 8, 6, 20, 19];


//8) Assigner à une variable $bulletinScolaire, le tableau suivant ["math" => 15, "français" => 12, "histoire-géo" => 8, "physique-chimie" => 18]

$bulletinScolaire = [
    "math" => 15,
    "français" => 12,
    "histoire-géo" => 8,
    "physique-chimie" => 18
];

//9) Assigner à une variable $noteEleve, le tableau suivant ["yoann" => [12, 15, 8, 6, 20, 19], "jeff" => [9, 5, 17, 16, 12, 13], "mathieu" => [20, 18, 8, 4, 15, 16]

$noteEleve = [
    "yoann" => [12, 15, 8, 6, 20, 19],
    "jeff" => [9, 5, 17, 16, 12, 13],
    "mathieu" => [20, 18, 8, 4, 15, 16]
];
?>


<main>
    <?php
    //10) Dans le tableau $yoann, soustraire 2 à chaque note à l'aide de la boucle foreach, puis afficher chaque note dans le <main> sous la forme : <h1> Note de Yoann </h1> <ul> <li> Note 1 : la_note</li>  ... </ul>

    echo "<h1> Note de Yoann </h1>";
    for ($i = 0; $i < sizeof($yoann); $i++) {
        $yoann[$i] -= 2;
        echo "<ul>";
        echo "<li> Note " . ($i + 1) . " : $yoann[$i] </li>";
        echo "</ul>";
    }


    //11) Dans le <main>, à partir du tableau $bulletinScolaire, afficher le nom de la matière, les notes et la moyenne de l'élève : <h1>Bulletin Scolaire de Yoann</h1> <ul> <li> Math : 15</li> ... <li> Moyenne Général : la_moyenne</li></ul>

    echo "<h1>Bulletin Scolaire de Yoann</h1>";
    echo "<ul> <li> Math : " . $bulletinScolaire["math"] . "</li>";
    echo "<li> Français : " . $bulletinScolaire["français"] . "</li>";
    echo "<li> Histoire-Géo : " . $bulletinScolaire["histoire-géo"] . "</li>";
    echo "<li> Physique-Chimie : " . $bulletinScolaire["physique-chimie"] . "</li>";
    $moyenne = array_sum($bulletinScolaire) / count($bulletinScolaire);
    echo "<li> Moyenne Général : " . $moyenne . "</li></ul>";


    //12) Dans le <main>, à partir du tableau $noteEleve, afficher le nom de l'élève, sa moyenne et la moyenne générale de la classe, sous la forme : <h1>Moyenne de la Classe</h1> <ul> <li> yoann : sa_moyenne </li> ... </ul> h2> Moyenne Générale : la_moyenne_de_la_classe </h2>

    echo "<h1>Moyenne de la Classe</h1>";
    $moyenneClasse = 0;
    foreach ($noteEleve as $eleve => $notes) {
        $moyenneEleve = array_sum($notes) / count($notes);
        echo "<ul> <li> $eleve : " . round($moyenneEleve, 2) . " </li></ul>";
        $moyenneClasse += $moyenneEleve;
    }
    $moyenneClasse /= count($noteEleve);
    echo "<h2> Moyenne Générale : " . round($moyenneClasse, 2) . "</h2>";

    //13) Pour chaque Elève du tableau $noteEleve, afficher dans le <main> sa note la plus élevé, et sa note la plus basse. (Ne pas hésiter à créer des fonctions pour cela)

    foreach ($noteEleve as $eleve => $notes) {
        $noteMax = max($notes);
        $noteMin = min($notes);
        echo "<h3> Notes de $eleve </h3>";
        echo "<ul> <li> Note la plus élevée : $noteMax </li>";
        echo "<li> Note la plus basse : $noteMin </li></ul>";
    }
    ?>
</main>