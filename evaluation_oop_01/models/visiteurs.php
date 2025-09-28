<?php

class Visiteurs
{

    public string $nomVisiteur;




    // ----------------------------------------------------------------//

    function __construct(string $nomVisiteur)
    {

        $this->nomVisiteur = $nomVisiteur;
    }

    // -----------------------------------------------------------------------//

    public static function ajouterVisiteur(Visiteurs $visiteur)
    {

        Zoo::$tableauVisiteur[] = $visiteur;
    }
}
