<?php

class ClassProduit
{
    private string $reference;
    private string $designation;
    private string $type;
    private int $quantite;
    private float $prixHt;
    private float $montantHt;

    // * Constructeur

    public function __construct(string $reference, string $designation, string $type, int $quantite, float $prixHt, float $montantHt)
    {
        $this->reference = $reference;
        $this->designation = $designation;
        $this->type = $type;
        $this->quantite = $quantite;
        $this->prixHt = $prixHt;
        $this->montantHt = $montantHt;
    }

    // * Destructeur
    public function __destruct() {}

    // * Getters
    public function getReference(): string
    {
        return $this->reference;
    }

    public function getDesignation(): string
    {
        return $this->designation;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function getPrixHt()
    {
        return $this->prixHt;
    }

    public function getMontantHt()
    {
        return $this->montantHt;
    }
}
