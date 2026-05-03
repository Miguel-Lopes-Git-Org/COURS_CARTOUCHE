<?php

switch ($_GET['action'] ?? 'pageFacture') {
    case 'pageFacture':
        require_once './src/controllers/ControllerPageFacture.php';
        showPageFacture();
        break;
    case 'detail':
        require_once './src/controllers/ControllerPageDetailFacture.php';
        showPageDetailFacture();
        break;
    default:
        // * Redirection vers la page facture en cas d'action inconnue
        require_once './src/controllers/ControllerPageFacture.php';
        showPageFacture();
        exit();
}
