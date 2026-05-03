<?php global $client, $facture, $entreprise, $avoir; ?>
<?php $title = "Détail Facture N°" . htmlspecialchars($facture->getNumFacture()); ?>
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

    <div class="client-info">
        <h2>Informations Client</h2>
        <p><strong>Nom :</strong> <?php echo htmlspecialchars($client->getNomClient()); ?></p>
        <p><strong>Adresse :</strong> <?php echo htmlspecialchars($client->getAdresseClient()); ?></p>
        <p><strong>Code Postal :</strong> <?php echo htmlspecialchars($client->getCodePostalClient()); ?></p>
        <p><strong>Ville :</strong> <?php echo htmlspecialchars($client->getVilleClient()); ?></p>
        <p><strong>Téléphone :</strong> <?php echo htmlspecialchars($client->getTelClient()); ?></p>
    </div>
</div>

<div class="facture-details-title">
    <h2>Facture numéro <?php echo htmlspecialchars($facture->getNumFacture()); ?></h2>
    <h2>en date du <?php echo htmlspecialchars($facture->getDateFacture()); ?></h2>
</div>

<table>
    <thead>
        <tr>
            <th>reference</th>
            <th>designation</th>
            <th>type</th>
            <th>quantité</th>
            <th>prix HT</th>
            <th>montant HT</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($facture->getLignes() as $ligne) : ?>
            <tr>
                <td><?php echo htmlspecialchars($ligne->getReference()); ?></td>
                <td><?php echo htmlspecialchars($ligne->getDesignation()); ?></td>
                <td><?php echo htmlspecialchars($ligne->getType()); ?></td>
                <td><?php echo htmlspecialchars($ligne->getQuantite()); ?></td>
                <td><?php echo htmlspecialchars($ligne->getPrixHt()); ?></td>
                <td><?php echo htmlspecialchars($ligne->getMontantHT()); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="avoirs-container" style="margin-top: 30px;">
    <h3>Avoirs associés</h3>
    <?php if (!empty($facture->getAvoirs())) : ?>
        <table class="table-avoirs" style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <thead>
                <tr style="background-color: #f2f2f2; text-align: left;">
                    <th style="padding: 10px; border-bottom: 1px solid #ddd;">Date</th>
                    <th style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($facture->getAvoirs() as $avoir) : ?>
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?php echo htmlspecialchars($avoir->getDateAvoir()); ?></td>
                        <td style="padding: 10px; border-bottom: 1px solid #ddd; text-align: right; color: #d9534f;">- <?php echo number_format($avoir->getMontantAvoir(), 2, ',', ' '); ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p style="font-style: italic; color: #666;">Aucun avoir associé à cette facture.</p>
    <?php endif; ?>
</div>

<div class="invoice-footer" style="margin-top: 20px; display: flex; justify-content: flex-end;">
    <div class="invoice-totals" style="width: 300px;">
        <div class="total-row" style="display: flex; justify-content: space-between; margin-bottom: 5px;">
            <span class="label"><strong>Total HT</strong></span>
            <span class="value"><strong><?php echo number_format($facture->getTotalHT(), 2, ',', ' '); ?> €</strong></span>
        </div>
        <div class="total-row" style="display: flex; justify-content: space-between; margin-bottom: 5px;">
            <span class="label">TVA (<?php echo $facture->getClient()->getTva(); ?>%)</span>
            <span class="value"><?php echo number_format($facture->getMontantTVA(), 2, ',', ' '); ?> €</span>
        </div>
        <div class="total-row" style="display: flex; justify-content: space-between; margin-bottom: 5px; border-top: 1px solid #ccc; padding-top: 5px;">
            <span class="label"><strong>Total TTC</strong></span>
            <span class="value"><strong><?php echo number_format($facture->getTotalTTC(), 2, ',', ' '); ?> €</strong></span>
        </div>

        <?php if ($facture->getTotalAvoirs() > 0): ?>
            <div class="total-row" style="display: flex; justify-content: space-between; margin-bottom: 5px; color: #d9534f;">
                <span class="label">Total Avoirs</span>
                <span class="value">- <?php echo number_format($facture->getTotalAvoirs(), 2, ',', ' '); ?> €</span>
            </div>
            <div class="total-row" style="display: flex; justify-content: space-between; margin-top: 10px; padding-top: 10px; border-top: 2px solid #000; font-size: 1.2em;">
                <span class="label"><strong>Reste à Payer</strong></span>
                <span class="value"><strong><?php echo number_format($facture->getResteAPayer(), 2, ',', ' '); ?> €</strong></span>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- FIN CONTENU -->

<!-- Terminer la capture du contenu -->
<?php $content = ob_get_clean(); ?>

<?php require_once('layout.php'); ?>