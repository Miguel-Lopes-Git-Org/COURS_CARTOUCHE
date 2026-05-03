<?php

class ClassFacture
{
    // * Attributs
    private int $numFacture;
    private string $dateFacture;
    private ClassClient $client;
    private array $lignes = [];
    private array $avoirs = [];

    // * Constructeur
    public function __construct(int $numFacture, string $dateFacture, ClassClient $client, array $lignes = [], array $avoirs = [])
    {
        $this->numFacture = $numFacture;
        $this->dateFacture = $dateFacture;
        $this->client = $client;
        $this->lignes = $lignes;
        $this->avoirs = $avoirs;
    }

    // * Destructeur
    public function __destruct() {}

    // * Getters
    public function getNumFacture(): int
    {
        return $this->numFacture;
    }

    public function getDateFacture(): string
    {
        return $this->dateFacture;
    }

    public function getClient(): ClassClient
    {
        return $this->client;
    }

    public function getlignes(): array
    {
        return $this->lignes;
    }

    public function getAvoirs(): array
    {
        return $this->avoirs;
    }

    public function getTotalHT(): float
    {
        $total = 0;
        foreach ($this->lignes as $produit) {
            $total += $produit->getMontantHt();
        }
        return $total;
    }

    public function getMontantTVA(): float
    {
        return $this->getTotalHT() * ($this->client->getTva() / 100);
    }

    public function getTotalTTC(): float
    {
        return $this->getTotalHT() + $this->getMontantTVA();
    }

    public function getTotalAvoirs(): float
    {
        $totalAvoirs = 0;
        foreach ($this->avoirs as $avoir) {
            $totalAvoirs += $avoir->getMontantAvoir();
        }
        return $totalAvoirs;
    }

    public function getResteAPayer(): float
    {
        return $this->getTotalTTC() - $this->getTotalAvoirs();
    }
}
