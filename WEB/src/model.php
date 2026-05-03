<?php

require_once('./src/classes/ClassFacture.php');

function loadEnvFile(): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }

    $envPaths = [
        dirname(__DIR__) . '/.env',
        dirname(__DIR__, 2) . '/.env',
    ];

    $envFile = null;
    foreach ($envPaths as $path) {
        if (is_readable($path)) {
            $envFile = $path;
            break;
        }
    }

    if ($envFile === null) {
        $loaded = true;
        return;
    }

    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        $loaded = true;
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);
        $value = trim($value, "\"'");

        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
        putenv("$key=$value");
    }

    $loaded = true;
}

function envValue(string $key): ?string
{
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }

    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }

    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
    }

    return null;
}

function getPDO(): PDO
{
    loadEnvFile();

    $dbDriver = envValue('DB_DRIVER') ?? 'pgsql';
    $dbHost = envValue('DB_HOST') ?? '127.0.0.1';
    $dbName = envValue('DB_NAME');
    $dbUser = envValue('DB_USER');
    $dbPass = envValue('DB_PASS');

    if ($dbName === null || $dbUser === null || $dbPass === null) {
        die('Configuration .env incomplète. Variables requises: DB_NAME, DB_USER, DB_PASS.');
    }

    $login = $dbDriver . ':host=' . $dbHost . ';dbname=' . $dbName;
    try {
        $pdo = new PDO($login, $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die('Erreur de connexion à la base de données : ' . $e->getMessage());
    }
}

function getClient($idClient)
{
    // * Obtenir une instance PDO
    $pdo = getPDO();

    try {
        // * Préparer la requete
        $requete = 'SELECT * FROM client_details_facture WHERE id_facture = :id_facture';
        $requete = $pdo->prepare($requete);

        // * Lier les paramètres et exécuter la requête
        $requete->bindParam(':id_facture', $idClient, PDO::PARAM_INT);
        $requete->execute();
    } catch (PDOException $e) {
        die('Erreur lors de la préparation de la requête : ' . $e->getMessage());
    }

    // * Importer les données dans une autre variable pour pouvoir fermer le curseur
    $client = $requete->fetch();

    if (!isset($client['tva'])) {
        $client['tva'] = ClassClient::$BASE_TVA;
    }

    // * Fermer le curseur
    $requete->closeCursor();
    // * Fermer la connexion
    $pdo = null;

    // * Retourner le résultat
    return $client;
}

function getFactures()
{
    // * Obtenir une instance PDO
    $pdo = getPDO();

    try {
        // * Préparer la requete
        $requete = 'SELECT * FROM factures_clients';
        $requete = $pdo->prepare($requete);
        // * Exécuter la requête
        $requete->execute();
    } catch (PDOException $e) {
        die('Erreur lors de la préparation de la requête : ' . $e->getMessage());
    }

    // * Importer les données dans une autre variable pour pouvoir fermer le curseur
    $factures = $requete->fetchAll();

    // * Fermer le curseur
    $requete->closeCursor();
    // * Fermer la connexion
    $pdo = null;

    // * Retourner le résultat
    return $factures;
}

function getDetailFacture($idFacture)
{
    // * Obtenir une instance PDO
    $pdo = getPDO();

    try {
        // * Préparer la requete
        $requete = 'SELECT * FROM facture_details WHERE id_facture = :id_facture';
        $requete = $pdo->prepare($requete);

        // * Lier les paramètres et exécuter la requête
        $requete->bindParam(':id_facture', $idFacture, PDO::PARAM_INT);
        $requete->execute();
    } catch (PDOException $e) {
        die('Erreur lors de la préparation de la requête : ' . $e->getMessage());
    }

    // * Importer les données dans une autre variable pour pouvoir fermer le curseur
    $detailFacture = $requete->fetchAll();

    // * Fermer le curseur
    $requete->closeCursor();
    // * Fermer la connexion
    $pdo = null;

    // * Retourner le résultat
    return $detailFacture;
}

function getInfoEntreprise()
{

    // * Obtenir une instance PDO
    $pdo = getPDO();

    try {
        // * Préparer la requete
        $requete = 'SELECT * FROM info_entreprise LIMIT 1';
        $requete = $pdo->prepare($requete);
        // * Exécuter la requête
        $requete->execute();
    } catch (PDOException $e) {
        die('Erreur lors de la préparation de la requête : ' . $e->getMessage());
    }

    // * Importer les données dans une autre variable pour pouvoir fermer le curseur
    $infoEntreprise = $requete->fetch();

    // * Fermer le curseur
    $requete->closeCursor();
    // * Fermer la connexion
    $pdo = null;

    // * Retourner le résultat
    return $infoEntreprise;
}


function getAvoir($idFacture)
{
    // * Obtenir une instance PDO
    $pdo = getPDO();

    try {
        // * Préparer la requete
        $requete = 'SELECT * FROM facture_avoir WHERE id_facture = :id_facture';
        $requete = $pdo->prepare($requete);
        // * Exécuter la requête
        $requete->bindParam(':id_facture', $idFacture, PDO::PARAM_INT);
        $requete->execute();
    } catch (PDOException $e) {
        die('Erreur lors de la préparation de la requête : ' . $e->getMessage());
    }

    // * Importer les données dans une autre variable pour pouvoir fermer le curseur
    $infoEntreprise = $requete->fetchAll();

    // * Fermer le curseur
    $requete->closeCursor();
    // * Fermer la connexion
    $pdo = null;

    // * Retourner le résultat
    return $infoEntreprise;
}
