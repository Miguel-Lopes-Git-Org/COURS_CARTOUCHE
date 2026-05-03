<?php

class ClassEntreprise
{
    // * Attributs
    private string $idEntreprise;
    private string $nomEntreprise;
    private string $adresseEntreprise;
    private string $codePostalEntreprise;
    private string $villeEntreprise;
    private string $telEntreprise;

    // * Constructeur
    public function __construct(string $idEntreprise, string $nomEntreprise, string $adresseEntreprise, string $codePostalEntreprise, string $villeEntreprise, string $telEntreprise)
    {
        $this->idEntreprise = $idEntreprise;
        $this->nomEntreprise = $nomEntreprise;
        $this->adresseEntreprise = $adresseEntreprise;
        $this->codePostalEntreprise = $codePostalEntreprise;
        $this->villeEntreprise = $villeEntreprise;
        $this->telEntreprise = $telEntreprise;
    }

    // * Destructeur
    public function __destruct() {}

    // * Getters

    public function getIdEntreprise(): string
    {
        return $this->idEntreprise;
    }

    public function getNomEntreprise(): string
    {
        return $this->nomEntreprise;
    }

    public function getAdresseEntreprise(): string
    {
        return $this->adresseEntreprise;
    }

    public function getCodePostalEntreprise(): string
    {
        return $this->codePostalEntreprise;
    }

    public function getVilleEntreprise(): string
    {
        return $this->villeEntreprise;
    }

    public function getTelEntreprise(): string
    {
        return $this->telEntreprise;
    }
}
