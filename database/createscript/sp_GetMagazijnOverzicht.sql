USE jamin;

DROP PROCEDURE IF EXISTS sp_GetMagazijnOverzicht;
DELIMITER $$

CREATE PROCEDURE sp_GetMagazijnOverzicht()
BEGIN
    SELECT 
          M.Id
        , P.Barcode
        , P.Naam
        , M.VerpakkingsEenheid
        , M.AantalAanwezig
    FROM Magazijn AS M
    INNER JOIN Product AS P 
        ON M.ProductId = P.Id
    ORDER BY P.Barcode desc;
    END$$

DELIMITER ;
