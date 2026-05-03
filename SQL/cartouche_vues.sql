CREATE VIEW factures_clients AS
SELECT f.id_facture, f.date_facture, c.nom
FROM facture f 
JOIN client c ON f.id_client = c.id_client;

CREATE VIEW client_details_facture AS
SELECT f.id_facture, f.date_facture, c.nom, c.adresse, c.cp, c.ville, c.tel
FROM facture f
JOIN client c ON f.id_client = c.id_client;

CREATE VIEW facture_details AS
SELECT f.id_facture, f.date_facture, ca.reference, ca.designation, ct.type, fc.quantite, ct.tarif, (fc.quantite * DetermineTarifFacture(fc.quantite, f.id_client, ca.reference, ct.type)) AS montant_ht
FROM facture f
JOIN facturer fc ON f.id_facture = fc.id_facture
JOIN cartouche ca ON fc.reference = ca.reference
JOIN cartouche_typee ct ON fc.reference = ct.reference AND fc.type = ct.type;

CREATE VIEW info_entreprise AS
SELECT *
FROM entreprise
WHERE id_entreprise = '2C';

CREATE VIEW facture_avoir AS
SELECT *
FROM avoir;