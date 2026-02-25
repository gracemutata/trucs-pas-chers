<?php

$article = 'boucle';
$prix = 15;
$devise = '$';


$articles_names = [
    "Bracelet",
    "Montre",
    "Cable USB",
    "Ecouteurs",
    "Carnets"
];

$articles_prix = [
    "Bracelet" => 5000,
    "Montre" => 13000,
    "Cable USB" => 7500,
    "Ecouteurs" => 25000,
    "Carnets" => 2500
];

$total = 0;
foreach($articles_prix as $prix ){
    $total = $total + $prix;
}

