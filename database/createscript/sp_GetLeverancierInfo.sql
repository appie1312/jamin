USE jamin;

DROP PROCEDURE IF EXISTS sp_GetLeverancierInfo;

DELIMITER $$

CREATE PROCEDURE sp_GetLeverancierInfo(IN p_LeverancierId TINYINT)
BEGIN
    SELECT 
        L.Naam AS LeverancierNaam,
        P.Naam AS ProductNaam,
        PPL.DatumLevering,
        PPL.Aantal,
        PPL.DatumEerstVolgendeLevering
    FROM ProductPerLeverancier AS PPL
    JOIN Leverancier AS L ON PPL.LeverancierId = L.Id
    JOIN Product AS P ON PPL.ProductId = P.Id
    WHERE PPL.LeverancierId = p_LeverancierId
    ORDER BY PPL.DatumLevering asc;
END$$

DELIMITER ;
