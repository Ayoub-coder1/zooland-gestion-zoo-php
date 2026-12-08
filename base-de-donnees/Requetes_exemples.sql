-- 1) Afficher tous les animaux
SELECT * FROM Animal;

-- 2) Afficher le nom latin des espèces
SELECT Nom_latin
FROM Espece;

-- 3) Afficher les noms des animaux commençant par Si
SELECT DISTINCT nomAnimal
FROM Animal
WHERE nomAnimal LIKE 'Si%';

-- 4) Afficher les noms des personnels avec leur salaire qui gagnent au moins 2500 euros
SELECT DISTINCT UPPER(Nom), Salaire
FROM Personnel
WHERE Salaire >= 2500
GROUP BY Nom, Salaire;

-- 5) Afficher les noms des personnels qui ont le salaire le plus élevé
SELECT DISTINCT Nom
FROM Personnel
WHERE Salaire = (SELECT MAX(Salaire) FROM Personnel);

-- 6) a modifierrrr ///////
SELECT DISTINCT Nom
FROM Personnel
WHERE Salaire = (SELECT MIN(Salaire) FROM Personnel);

-- 7) Donner le salaire moyen des personnels
SELECT AVG(Salaire)
FROM Personnel;

-- 8) Combien d'employés qui travaillent dans chaque boutique
SELECT Nom_boutique, COUNT(E.Id_personnel)
FROM Boutique B, Est_employe E
WHERE B.Id_boutique = E.Id_boutique
GROUP BY Nom_boutique;

-- 9) Quel est le chiffre d'affaires de chaque boutique
SELECT Nom_boutique, SUM(Montant_CA)
FROM Boutique B, Chiffre_d_affaire C
WHERE C.Id_boutique = B.Id_boutique
GROUP BY Nom_boutique;

-- 10) Afficher les animaux qui appartiennent à l’espèce Lion et Gorille
SELECT nomAnimal
FROM Animal
WHERE Nom_latin = 'Panthera_leo'
UNION
SELECT nomAnimal
FROM Animal
WHERE Nom_latin = 'Gorilla_gorilla';

-- 11) Afficher les réparations qui ne sont faites par aucun prestataire
SELECT R.Id_reparation, R.NatureRep
FROM Reparation R
WHERE NOT EXISTS (
    SELECT *
    FROM Fait_appel F
    WHERE F.Id_reparation = R.Id_reparation
);

-- 12) Quels sont les soigneurs qui sont spécialisés dans toutes les espèces
-- Méthode 1
SELECT S.Id_Soigneur
FROM Soigneur S
WHERE NOT EXISTS (
    SELECT E.Nom_latin
    FROM Espece E
    WHERE NOT EXISTS (
        SELECT *
        FROM Specialise SP
        WHERE SP.Id_Soigneur = S.Id_Soigneur
        AND SP.Nom_latin = E.Nom_latin
    )
);

-- Méthode 2
SELECT S.Id_Soigneur
FROM Soigneur S
WHERE NOT EXISTS (
    SELECT *
    FROM (
        SELECT E.Nom_latin FROM Espece E
        MINUS
        SELECT SP.Nom_latin FROM Specialise SP
        WHERE SP.Id_Soigneur = S.Id_Soigneur
    )
);

-- Méthode 3
SELECT S.Id_Soigneur
FROM Soigneur S
WHERE (
    SELECT COUNT(*)
    FROM Specialise SP
    WHERE SP.Id_Soigneur = S.Id_Soigneur
) = (
    SELECT COUNT(*) FROM Espece
);

-- 13) Afficher tous les soigneurs et leur remplaçant (si existant)
SELECT S.Id_soigneur, NVL(S.Id_soigneurRemplacant, 'Pas de remplaçant') AS Remplaçant
FROM Soigneur S, Soigneur R
WHERE S.Id_soigneurRemplacant = R.Id_soigneur(+);

-- 14) Afficher les noms des espèces et si elles sont menacées ou non
SELECT DISTINCT Nom_usuel, NVL(Menace, 'Information non disponible') AS Menace
FROM Espece;

-- 15) Afficher toutes les combinaisons possibles de visiteurs et d’animaux
SELECT V.Id_visiteur, V.NomVisit, V.PrenomVisit, A.Id_animal, A.nomAnimal, A.Nom_latin
FROM Visiteur V, Animal A;

-- 16) Affiche les animaux qui ont un poids supérieur à 20 avec leur poids arrondi
SELECT Id_animal, nomAnimal, ROUND(Poids) AS "Poids_Arrondi(kg)"
FROM Animal
WHERE Poids > 20;


 --17)Recupérer le chiffre d’affaires mensuel 
SELECT TO_CHAR(Date_CA, 'MM/YYYY') AS Mois,SUM(Montant_CA) AS Chiffre_Mensuel
FROM Chiffre_d_affaire
GROUP BY TO_CHAR(Date_CA, 'MM/YYYY')
ORDER BY Mois;

--18)Recupérer le chiffre d’affaires annuel
SELECT TO_CHAR(Date_CA, 'YYYY') AS Annee,SUM(Montant_CA) AS Chiffre_Annuel
FROM Chiffre_d_affaire
GROUP BY TO_CHAR(Date_CA, 'YYYY')
ORDER BY Annee;

--19)Afficher les soigneurs ayant effectué des soins sur un animal
SELECT DISTINCT V.Id_veterinaire,V.NomVet,V.PrenomVet,A.Id_animal,A.nomAnimal
FROM Veterinaire V
JOIN Realise1 R ON V.Id_veterinaire = R.Id_veterinaire
JOIN Animal A ON R.Id_animal = A.Id_animal
ORDER BY V.Id_veterinaire;

--20)Afficher les espèces qui ne supportent aucune autre espèce
SELECT E.Nom_latin
FROM Espece E
WHERE NOT EXISTS (
    SELECT *
    FROM Cohabiter C
    WHERE C.Nom_latin1 = E.Nom_latin);
    

