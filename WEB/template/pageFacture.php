<?php global $factures; ?>
<?php $title = "Factures"; ?>
<?php require_once('./src/classes/ClassFacture.php'); ?>

<!-- Commencer à captuer le contenu -->
<?php ob_start(); ?>

<!-- CONTENU -->
<div class="header-container">
    <div class="company-info">
        <h1><?php echo $entreprise->getNomEntreprise(); ?></h1>
        <p><?php echo htmlspecialchars($entreprise->getAdresseEntreprise()); ?></p>
        <p><?php echo htmlspecialchars($entreprise->getCodePostalEntreprise()) . ' ' . htmlspecialchars($entreprise->getVilleEntreprise()); ?></p>
        <p><?php echo htmlspecialchars($entreprise->getTelEntreprise()); ?></p>
    </div>
</div>

<h1 class="page-title">Liste des factures</h1>

<table>
    <thead>
        <tr>
            <th>Numéro de facture</th>
            <th>Date de facture</th>
            <th>Nom du client</th>
            <th>Détail</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($factures as $facture) : ?>
            <tr>
                <td><?php echo htmlspecialchars($facture->getNumFacture()); ?></td>
                <td><?php echo htmlspecialchars($facture->getDateFacture()); ?></td>
                <td><?php echo htmlspecialchars($facture->getClient()->getNomClient()); ?></td>
                <!-- * rediriger vers la page des détails avec l'id de la facture -->
                <td><a href="?action=detail&id=<?php echo htmlspecialchars($facture->getNumFacture()); ?>">Détail</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- FIN CONTENU -->

<!-- Terminer la capture du contenu -->
<?php $content = ob_get_clean(); ?>

<?php require_once('layout.php'); ?>