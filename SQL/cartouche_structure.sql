DROP TABLE IF EXISTS deduire;
DROP TABLE IF EXISTS facturer;
DROP TABLE IF EXISTS concerner;
DROP TABLE IF EXISTS contrat;
DROP TABLE IF EXISTS avoir;
DROP TABLE IF EXISTS facture;
DROP TABLE IF EXISTS client_occasionnel;
DROP TABLE IF EXISTS client_regulier;
DROP TABLE IF EXISTS entreprise;
DROP TABLE IF EXISTS cartouche_typee;
DROP TABLE IF EXISTS cartouche;
DROP TABLE IF EXISTS client;

-- * 2. Ajout de la contraintre NOT NULL pour le nom du client *
CREATE TABLE client(
   id_client INT,
   nom VARCHAR(100) NOT NULL,
   adresse VARCHAR(200),
   cp CHAR(5),
   ville VARCHAR(50),
   tel VARCHAR(13),
   PRIMARY KEY(id_client)
);

CREATE TABLE cartouche(
   reference CHAR(5),
   designation VARCHAR(150),
   PRIMARY KEY(reference)
);

CREATE TABLE entreprise (
	id_entreprise VARCHAR(5) PRIMARY KEY,
	nom VARCHAR(100),
	adresse VARCHAR(50),
	cp VARCHAR(5),
	ville VARCHAR(50),
	tel VARCHAR(15)
);


-- * 1. Ajout du check des tarifs strictement positif *
CREATE TABLE cartouche_typee(
   reference CHAR(5),
   type CHAR(1),
   tarif DECIMAL(9,2) CHECK(tarif >= 0),
   PRIMARY KEY(reference, type),
   FOREIGN KEY(reference) REFERENCES cartouche(reference)
);

-- * 5. Le nom du contact doit être toujours différent du nom du client ou null *

CREATE TABLE client_regulier(
   id_client INT,
   nom_contact VARCHAR(100),
   PRIMARY KEY(id_client),
   FOREIGN KEY(id_client) REFERENCES client(id_client)
);

CREATE OR REPLACE FUNCTION verifier_nom_contact()
RETURNS TRIGGER AS $$
DECLARE
    v_nom_client VARCHAR(100); -- stocker le nom trouvé
BEGIN
    -- * Si le nom_contact est NULL alors on ne vérifie pas le reste
    IF NEW.nom_contact IS NULL THEN
        RETURN NEW;
    END IF;

    -- * récupération du nom du client
    SELECT nom INTO v_nom_client
    FROM client
    WHERE id_client = NEW.id_client;

    -- * Comparaison des deux noms et si c'est égale alors on met le nom_contact à NULL
    IF v_nom_client = NEW.nom_contact THEN
        NEW.nom_contact := NULL;
    END IF;

   --  * Retourner la ligne qui à peut être été modifiée à NULL ou pas *
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_bloque_nom_identique
BEFORE INSERT OR UPDATE ON client_regulier
FOR EACH ROW
EXECUTE FUNCTION verifier_nom_contact();

-- * Fin 5*

CREATE TABLE client_occasionnel(
   id_client INT,
   PRIMARY KEY(id_client),
   FOREIGN KEY(id_client) REFERENCES client(id_client)
);

CREATE TABLE facture(
   id_facture INT,
   date_facture DATE,
   id_client INT NOT NULL,
   PRIMARY KEY(id_facture),
   FOREIGN KEY(id_client) REFERENCES client(id_client)
);

CREATE TABLE avoir(
   id_avoir INT,
   montant DECIMAL(9,2) CHECK(montant >= 0),
   date_avoir DATE,
   id_facture INT NOT NULL,
   PRIMARY KEY(id_avoir),
   FOREIGN KEY(id_facture) REFERENCES facture(id_facture)
);

-- * 3. Vérifications de la durée du contrat *
CREATE TABLE contrat(
   id_contrat INT,
   date_contrat DATE,
   duree INT CHECK(duree = 60 OR duree = 90),
   id_client INT NOT NULL,
   PRIMARY KEY(id_contrat),
   FOREIGN KEY(id_client) REFERENCES client_regulier(id_client)
);

-- * 1. Ajout du check des tarifs strictement positif *
CREATE TABLE concerner(
   reference CHAR(5),
   type CHAR(1),
   id_contrat INT,
   quantite_mini INT CHECK(quantite_mini > 0 AND quantite_mini < 1000),
   tarif DECIMAL(9,2) CHECK(tarif >= 0),
   PRIMARY KEY(reference, type, id_contrat),
   FOREIGN KEY(reference, type) REFERENCES cartouche_typee(reference, type),
   FOREIGN KEY(id_contrat) REFERENCES contrat(id_contrat)
);

-- * 4. Les quantités doivent être sctrictement positif et inférieur à 1000 pièces*
CREATE TABLE facturer(
   reference CHAR(5),
   type CHAR(1),
   id_facture INT,
   quantite INT CHECK(quantite > 0 AND quantite < 1000),
   PRIMARY KEY(reference, type, id_facture),
   FOREIGN KEY(reference, type) REFERENCES cartouche_typee(reference, type),
   FOREIGN KEY(id_facture) REFERENCES facture(id_facture)
);

CREATE TABLE deduire(
   id_facture INT,
   id_avoir INT,
   PRIMARY KEY(id_facture, id_avoir),
   FOREIGN KEY(id_facture) REFERENCES facture(id_facture),
   FOREIGN KEY(id_avoir) REFERENCES avoir(id_avoir)
);