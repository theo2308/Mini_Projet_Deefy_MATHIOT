DELIMITER $$

-- Exemple 1 : Empêcher l'insertion d'une piste dont le titre est vide
DROP TRIGGER IF EXISTS verification_titre_piste$$
CREATE TRIGGER verification_titre_piste
BEFORE INSERT ON Piste
FOR EACH ROW 
BEGIN 
    IF (TRIM(NEW.titre) = '') THEN
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'Le titre de la piste ne peut pas être vide.';
    END IF;
END$$

-- Exemple 2 : Empêcher de modifier l'appartenance d'une piste à une autre playlist par erreur
DROP TRIGGER IF EXISTS modif_piste_playlist$$
CREATE TRIGGER modif_piste_playlist 
BEFORE UPDATE ON Piste 
FOR EACH ROW 
BEGIN 
    IF (OLD.idPlaylist != NEW.idPlaylist) THEN 
        SIGNAL SQLSTATE '45000' 
        SET MESSAGE_TEXT = 'On ne peut pas changer une piste de playlist directement de cette façon.';
    END IF;
END$$

DELIMITER ;