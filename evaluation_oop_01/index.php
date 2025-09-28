<?php


require_once 'models/animaux.php';
require_once 'models/visiteurs.php';
require_once 'services/zoo.php';


$loulou = new Animaux("Loulou", "carnivore", "loup", 1);
$valentin = new Animaux("Valentin", "herbivore", "tortue", 2);
$damien = new Animaux("Damien", "charognard", "buzard", 3);
$ludovic = new Animaux("Ludovic", "carnivore", "serpent", 4);

Animaux::ajouterAnimal($loulou);
Animaux::ajouterAnimal($valentin);
Animaux::ajouterAnimal($damien);
Animaux::ajouterAnimal($ludovic);

$wahid = new Animaux("Wahid", "herbivore", "lémurien", 5);
$jordan = new Animaux("Jordan", "carnivore", "black mamba", 6);
$elodie = new Animaux("elodie", "carnivore", "chouette", 7);

Zoo::ajouterAnimal($wahid);
Zoo::ajouterAnimal($jordan);
Zoo::ajouterAnimal($elodie);

Zoo::livraison();

$loic = new Visiteurs("Loic");
$yannick = new Visiteurs("Yannick");
$yassine = new Visiteurs("Yassine");
$enzo = new Visiteurs("Enzo");

Zoo::vendreBillet($loic);
Zoo::vendreBillet($yannick);
Zoo::vendreBillet($yassine);
Zoo::vendreBillet($enzo);


Zoo::ouvrirPorte();
