<?php

require_once('./src/model.php');
require_once('./src/classes/ClassFacture.php');
require_once('./src/classes/ClassClient.php');
require_once('./src/classes/ClassLigne.php');
require_once('./src/classes/ClassEntreprise.php');
require_once('./src/classes/ClassAvoir.php');

function showPageDetailFacture()
{

    global $client, $facture, $entreprise;

    // * Récupérer l'ID de la facture et vérifier si elle est présente
    $idFacture = $_GET['id'] ?? null;

    if ($idFacture === null) {
        die("ID de facture manquant.");
    }

    // * Récupérer les détails de la facture depuis le model

    $detailFacture = getDetailFacture($idFacture);

    if (!$detailFacture) {
        die("Facture non trouvée.");
    }

    // * Récupérer les informations détaillé d'un client

    $detailClient = getClient($idFacture);

    if (!$detailClient) {
        die("Client non trouvé.");
    }


    // * Transformer les données reçues en classes
    // * Créer l'objet ClassClient
    $client = new ClassClient(
        $detailClient['nom'],
        $detailClient['adresse'],
        $detailClient['cp'],
        $detailClient['ville'],
        $detailClient['tel'],
        $detailClient['tva']
    );

    // * Créer les objets ClassProduit
    $produits[] = [];

    foreach ($detailFacture as $index => $produitData) {
        $produit = new ClassProduit(
            $produitData['reference'],
            $produitData['designation'],
            $produitData['type'],
            $produitData['quantite'],
            $produitData['tarif'],
            $produitData['montant_ht']
        );

        $produits[$index] = $produit;
    }

    // * Récupérer les informations de l'avoir si il y en a un au moins
    $avoirData = getAvoir($idFacture);
    $avoirs = [];

    if ($avoirData) {
        foreach ($avoirData as $index => $avoirItem) {
            $avoir = new ClassAvoir(
                $avoirItem['montant'],
                $avoirItem['date_avoir']
            );

            $avoirs[$index] = $avoir;
        }
    }


    // * Créer l'objet ClassFacture
    $facture = new ClassFacture(
        $detailFacture[0]['id_facture'],
        $detailFacture[0]['date_facture'],
        $client,
        $produits,
        $avoirs
    );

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
    require_once('./template/pageDetailFacture.php');
}
