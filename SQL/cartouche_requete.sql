-- * E: écrire une requete dont le résultat doit se présenter sous forme "id_facture, date, nom"*

SELECT f.id_facture, f.date_facture, c.nom
FROM facture f 
JOIN client c ON f.id_client = c.id_client;

-- * F: écrire unre requête qui donne le résultat suivant pour la facture 124 "reference, designation, type, quantite, tarif*

SELECT ca.reference, ca.designation, fc.type, fc.quantite, ct.tarif
FROM facturer fc
JOIN cartouche ca ON fc.reference = ca.reference
JOIN cartouche_typee ct ON fc.reference = ct.reference AND fc.type = ct.type
WHERE fc.id_facture = 124;

-- * G: Ajouter dans votre requête un calcul qui affiche le total hors taxes de chaque ligne.*
SELECT ca.reference, ca.designation, fc.type, fc.quantite, ct.tarif, (fc.quantite * ct.tarif) AS total_ligne_ht
FROM facturer fc
JOIN cartouche ca ON fc.reference = ca.reference
JOIN cartouche_typee ct ON fc.reference = ct.reference AND fc.type = ct.type
WHERE fc.id_facture = 124;


-- * I 1. affiche la liste des clients ayant un contrat avec un tarif négocié selon la quantité minimale commandée *

SELECT ct.id_client, co.quantite_mini, co.tarif, co.reference, co.type
FROM concerner co 
JOIN contrat ct ON co.id_contrat = ct.id_contrat;

-- * I 2. affiche pour la référence B204 de type N, le client 3 *

SELECT f.date_facture, c.reference, c.designation, ct.type, fc.quantite , ct.tarif, co.quantite_mini, co.tarif AS tarif_negocie, (fc.quantite * DetermineTarifFacture(fc.quantite, f.id_client, c.reference, ct.type)) AS total_ligne_ht
FROM facturer fc
JOIN facture f ON fc.id_facture = f.id_facture
JOIN cartouche_typee ct ON fc.reference = ct.reference AND fc.type = ct.type
JOIN cartouche c ON fc.reference = c.reference
JOIN concerner co ON fc.reference = co.reference AND fc.type = co.type
WHERE c.reference = 'B204' 
AND ct.type = 'N' 
AND f.id_client = 3;

