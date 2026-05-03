CREATE OR REPLACE FUNCTION DetermineTarifFacture(p_quantite INT,p_id_client INT,p_reference CHAR(5),p_type CHAR(1)) 
RETURNS DECIMAL(9,2) AS $$
DECLARE
    is_client_regulier INT;
    v_tarif DECIMAL(9,2);
BEGIN
    -- * 1. Vérifier si le client régulier existe
    SELECT COUNT(*) INTO is_client_regulier
    FROM client_regulier
    WHERE id_client = p_id_client
    LIMIT 1;

    -- * 2. Rechercher le tarif négocié si le client est régulier
    IF is_client_regulier = 1 THEN
        SELECT co.tarif
        INTO v_tarif
        FROM concerner co
        JOIN contrat ct ON co.id_contrat = ct.id_contrat
        WHERE ct.id_client = p_id_client
        AND co.reference = p_reference
        AND co.type = p_type
        AND co.quantite_mini <= p_quantite
        ORDER BY co.quantite_mini DESC
        LIMIT 1;
    END IF;

    -- * 3. Si pas de tarif négocié alors on cherche le tarif normale
    IF v_tarif IS NULL THEN
        SELECT tarif
        INTO v_tarif
        FROM cartouche_typee
        WHERE reference = p_reference
          AND type = p_type;
    END IF;
    RETURN v_tarif;
END;
$$ LANGUAGE plpgsql;