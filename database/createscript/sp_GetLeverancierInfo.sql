USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo;

DELIMITER $$

CREATE PROCEDURE sp_GetLeverancierInfo(IN p_ProductId TINYINT)
BEGIN
    SELECT 
        L.Id AS LeverancierId,
        L.Naam AS LeverancierNaam,
        L.ContactPersoon,
        L.LeverancierNummer,
        L.Mobiel,
        PPL.DatumLevering,
        PPL.Aantal,
        PPL.DatumEerstVolgendeLevering
    FROM ProductPerLeverancier AS PPL
    JOIN Leverancier AS L ON PPL.LeverancierId = L.Id
    WHERE PPL.ProductId = p_ProductId
    ORDER BY PPL.DatumLevering ASC;
END$$

DELIMITER ;
