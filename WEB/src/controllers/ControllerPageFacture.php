<?php

// * Class et fonctions requises
require_once('./src/model.php');
require_once('./src/classes/ClassFacture.php');
require_once('./src/classes/ClassClient.php');
require_once('./src/classes/ClassEntreprise.php');

function showPageFacture()
{

    global $factures, $entreprise;

    // * Récupération des factures dans une variable globale
    $factures = getFactures();

    $nomClient = [];

    // * Transformation des données en objets de ClassFacture
    foreach ($factures as $index => $factureData) {

        // Création de l'objet ClassClient et regarder si il existe pas déjà
        foreach ($nomClient as $clientExist) {
            if ($clientExist->getNomClient() === $factureData['nom']) {
                $client = $clientExist;
                break;
            }
        }

        // Si le client n'existe pas on le crée
        if (!isset($client)) {
            $client = new ClassClient(
                $factureData['nom'],
                "",
                "",
                "",
                "",
                ClassClient::$BASE_TVA
            );
        }

        $nomClient[] = $client;

        $facture = new ClassFacture(
            $factureData['id_facture'],
            $factureData['date_facture'],
            $client,
            []
        );

        $factures[$index] = $facture;
    }

    // * Récupérer les informations de l'entreprise
    $infoEntreprise = getInfoEntreprise();

    // * Créer l'objet ClassEntreprise
    $entreprise = new ClassEntreprise(
        $infoEntreprise['id_entreprise'],
        $infoEntreprise['nom'],
        $infoEntreprise['adresse'],
        $infoEntreprise['cp'],
        $infoEntreprise['ville'],
        $infoEntreprise['tel']
    );

    // * Inclusion du template
    require_once('./template/pageFacture.php');
}
