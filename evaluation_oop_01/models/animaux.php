<?php

class Animaux
{
    protected string $nomAnimal;
    protected string $regime;
    protected string $type;
    protected int $numeroCage;



    public static function ajouterAnimal(Animaux $animal)
    {

        Zoo::$tableauZoo[] = $animal;
    }





    function __construct(string $nomAnimal = "inconnu", string $regime, string $type, int $numeroCage)
    {

        $this->nomAnimal = $nomAnimal;
        $this->regime = $regime;
        $this->type = $type;
        $this->numeroCage = $numeroCage;
    }


    public static function faireLeShow($newAnimal)
    {

        echo "Cet animal $newAnimal->regime qui est un $newAnimal->type et qui s'apelle $newAnimal->nomAnimal est en train de faire le show<br>";
    }

    public static function donnerNaissance(Animaux $animal)
    {

        $enfant = new Animaux(type: $animal->type, numeroCage: $animal->numeroCage, regime: $animal->regime);

        Zoo::naissance();

        echo "je suis l'enfant de $animal->nomAnimal, je suis un $enfant->type, je suis $enfant->regime, je m'apelle $enfant->nomAnimal<br>";

        return $enfant;
    }
}


// cet animal carnivore qui est un mlion et qui s'apelle concon
// $passager1 = new Passager("DAMIEN", "B32549", 1);
