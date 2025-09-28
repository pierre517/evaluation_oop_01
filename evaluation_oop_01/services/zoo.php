<?php


require_once 'models/animaux.php';
require_once 'models/visiteurs.php';

class Zoo
{

    public static int $billet = 0;

    public static array $tableauLivraison;
    public static array $tableauVisiteur;
    public static array $tableauZoo;


    // -------------------------------------------------------------//


    public static function ajouterAnimal(Animaux $animal)
    {

        self::$tableauLivraison[] = $animal;
    }

    // ----------------------------------------------------------//

    public static function vendreBillet($visiteur)
    {

        self::$billet = self::$billet + 1;

        Visiteurs::ajouterVisiteur($visiteur);

        echo "$visiteur->nomVisiteur a acheté un billet <br>";
    }

    // -------------------------------------------------------------------//

    public static function naissance()
    {

        echo "un nouvel animal est né dans le zoo <br>";
    }

    // --------------------------------------------------------------------//

    public static function livraison()
    {

        foreach (self::$tableauLivraison as $animal) {

            self::$tableauZoo[] = $animal;
        }
        echo "une livraison de " . count(self::$tableauLivraison) . " animaux a été effectuée <br>";
    }

    // -----------------------------------------------------------------------//

    public static function ouvrirPorte()
    {


        if (self::$billet < 2) {
            echo "les portes sont fermées, il n'y a pas assez de billet vendu <br>";
            exit;
        } else {
            foreach (self::$tableauVisiteur as $key => $visiteur) {
                echo "$visiteur->nomVisiteur commence la visite <br>";
                if (round(count(self::$tableauVisiteur)) / 2  == $key) {
                    Animaux::donnerNaissance(self::$tableauZoo[1]);
                }
                foreach (self::$tableauZoo as $animal) {
                    Animaux::faireLeShow($animal);
                }
            }
            Animaux::donnerNaissance($animal);
        }
    }
}
