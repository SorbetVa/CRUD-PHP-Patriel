-- Question 1
SELECT `titres`,`auteurs` FROM `contacts`
-- Question 2
SELECT `titres`,`nom_categorie`  ORDER BY `nom_categorie`,`titres`NATURAL JOIN
-- Question 3
SELECT `titres`,`auteurs` FROM `contacts` WHERE `prix_unitaire` >10 NATURAL JOIN
-- Question 4
INSERT TO `Categorie` (`nom_categorie`) VALUE (:Dévelopement personelle)
-- Question 5

--Question 6
USE `librairie_ouverte`
DELETE * WHERE `prix_unitaire` < 5 NATURAL JOIN
-- Question 7  
SELECT `id_commande`,`date_commande`,`nom`,`prenom`