<?php

class ClassAvoir
{
    // * Attributs

    private float $montantAvoir;
    private string $dateAvoir;

    // * Constructeur
    public function __construct(float $montantAvoir, string $dateAvoir)
    {
        $this->montantAvoir = $montantAvoir;
        $this->dateAvoir = $dateAvoir;
    }

    // * Destructeur
    public function __destruct() {}

    // * Getters
    public function getMontantAvoir(): float
    {
        return $this->montantAvoir;
    }

    public function getDateAvoir(): string
    {
        return $this->dateAvoir;
    }
}
