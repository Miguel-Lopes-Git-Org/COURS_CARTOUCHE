<?php

class ClassClient
{
    // * Attributs
    private string $nomClient;

    // * Attributs page facture détail
    private string $adresseClient;
    private string $codePostalClient;
    private string $villeClient;
    private string $telClient;
    private float $tva;

    public static float $BASE_TVA = 20.0;

    // * Constructeur
    public function __construct(string $nomClient, string $adresseClient, string $codePostalClient, string $villeClient, string $telClient, float $tva)
    {
        $this->nomClient = $nomClient;
        $this->adresseClient = $adresseClient;
        $this->codePostalClient = $codePostalClient;
        $this->villeClient = $villeClient;
        $this->telClient = $telClient;
        $this->tva = $tva;
    }

    // * Destructeur
    public function __destruct() {}

    // * Getters
    public function getNomClient(): string
    {
        return $this->nomClient;
    }

    public function getAdresseClient(): string
    {
        return $this->adresseClient;
    }

    public function getCodePostalClient(): string
    {
        return $this->codePostalClient;
    }

    public function getVilleClient(): string
    {
        return $this->villeClient;
    }

    public function getTelClient(): string
    {
        return $this->telClient;
    }

    public function getTva(): float
    {
        return $this->tva;
    }
}
