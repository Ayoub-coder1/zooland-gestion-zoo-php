CREATE TABLE Espece (
    Nom_latin VARCHAR(50),
    Nom_usuel VARCHAR(50),
    Menace CHAR(3),
    CONSTRAINT pk_espece PRIMARY KEY (Nom_latin)
);

CREATE TABLE Cohabiter (
    Nom_latin1 VARCHAR(50),
    Nom_latin2 VARCHAR(50),
    CONSTRAINT pk_cohabiter PRIMARY KEY (Nom_latin1, Nom_latin2),
    CONSTRAINT fk_cohabiter_espece1 FOREIGN KEY (Nom_latin1) REFERENCES Espece(Nom_latin) ON DELETE CASCADE,
    CONSTRAINT fk_cohabiter_espece2 FOREIGN KEY (Nom_latin2) REFERENCES Espece(Nom_latin) ON DELETE CASCADE
);

CREATE TABLE Zone (
    Id_zone VARCHAR(50),
    NomZone VARCHAR(50),
    CONSTRAINT pk_zone PRIMARY KEY (Id_zone)
);

CREATE TABLE Enclos (
    Id_enclos VARCHAR(50),
    Latitude FLOAT,
    Longitude FLOAT,
    Surface FLOAT,
    Id_zone VARCHAR(50),
    CONSTRAINT pk_enclos PRIMARY KEY (Id_enclos),
    CONSTRAINT fk_enclos_zone FOREIGN KEY (Id_zone) REFERENCES Zone(Id_zone) ON DELETE CASCADE
);

CREATE TABLE Animal (
    Id_animal VARCHAR(50),
    nomAnimal VARCHAR(50),
    Poids FLOAT,
    RegimeAlimentaire VARCHAR(50),
    DateNaissanceAnimal DATE,
    Est_dans_zoo CHAR(3),
    Nom_latin VARCHAR(50),
    Id_animalPere VARCHAR(50),
    Id_animalMere VARCHAR(50),
    Id_enclos VARCHAR(50),
    CONSTRAINT pk_animal PRIMARY KEY (Id_animal),
    CONSTRAINT fk_animal_espece FOREIGN KEY (Nom_latin) REFERENCES Espece(Nom_latin) ON DELETE CASCADE,
    CONSTRAINT fk_animal_pere FOREIGN KEY (Id_animalPere) REFERENCES Animal(Id_animal),
    CONSTRAINT fk_animal_mere FOREIGN KEY (Id_animalMere) REFERENCES Animal(Id_animal),
    CONSTRAINT fk_animal_enclos FOREIGN KEY (Id_enclos) REFERENCES Enclos(Id_enclos) ON DELETE CASCADE
);

CREATE TABLE Soin (
    Id_soin VARCHAR(50),
    Id_animal VARCHAR(50),
    TypeSoin VARCHAR(50),
    Dose_soin FLOAT,
    CONSTRAINT pk_soin PRIMARY KEY (Id_soin),
    CONSTRAINT fk_soin_animal FOREIGN KEY (Id_animal) REFERENCES Animal(Id_animal) ON DELETE CASCADE
);

CREATE TABLE Veterinaire (
    Id_veterinaire VARCHAR(50),
    NumeroTelVet VARCHAR(20),
    NomVet VARCHAR(50),
    PrenomVet VARCHAR(50),
    AdresseVet VARCHAR(50),
    CONSTRAINT pk_veterinaire PRIMARY KEY (Id_veterinaire)
);

CREATE TABLE Realise1 (
    Id_veterinaire VARCHAR(50),
    Id_soin VARCHAR(50),
    Id_animal VARCHAR(50),
    Date_Soin DATE,
    CONSTRAINT pk_realise1 PRIMARY KEY (Id_veterinaire, Id_soin, Id_animal),
    CONSTRAINT fk_realise1_vet FOREIGN KEY (Id_veterinaire) REFERENCES Veterinaire(Id_veterinaire),
    CONSTRAINT fk_realise1_soin FOREIGN KEY (Id_soin) REFERENCES Soin(Id_soin) ON DELETE CASCADE,
    CONSTRAINT fk_realise1_animal FOREIGN KEY (Id_animal) REFERENCES Animal(Id_animal) ON DELETE CASCADE
);

CREATE TABLE Contribution (
    Id_contribution VARCHAR(50),
    Nom_Contr VARCHAR(50),
    CONSTRAINT pk_contribution PRIMARY KEY (Id_contribution)
);

CREATE TABLE Visiteur (
    Id_visiteur VARCHAR(50),
    NomVisit VARCHAR(50),
    PrenomVisit VARCHAR(50),
    CONSTRAINT pk_visiteur PRIMARY KEY (Id_visiteur)
);

CREATE TABLE Prestation (
    Id_prestation VARCHAR(50),
    NomPrest VARCHAR(50),
    CONSTRAINT pk_prestation PRIMARY KEY (Id_prestation)
);

CREATE TABLE Donne (
    Id_contribution VARCHAR(50),
    Id_prestation VARCHAR(50),
    CONSTRAINT pk_donne PRIMARY KEY (Id_contribution, Id_prestation),
    CONSTRAINT fk_donne_contribution FOREIGN KEY (Id_contribution) REFERENCES Contribution(Id_contribution),
    CONSTRAINT fk_donne_prestation FOREIGN KEY (Id_prestation) REFERENCES Prestation(Id_prestation)
);

CREATE TABLE Reparation (
    Id_reparation VARCHAR(50),
    NatureRep VARCHAR(50),
    CONSTRAINT pk_reparation PRIMARY KEY (Id_reparation)
);

CREATE TABLE Prestataire (
    Id_prestataire VARCHAR(50),
    NomPres VARCHAR(50),
    PrenomPrest VARCHAR(50),
    NumeroTelephonePrest CHAR(10),
    Role_Prest VARCHAR(50),
    CONSTRAINT pk_prestataire PRIMARY KEY (Id_prestataire)
);

CREATE TABLE Personnel (
    Id_personnel VARCHAR(50),
    Nom VARCHAR(50),
    Prenom VARCHAR(50),
    Mot_de_passe VARCHAR(255),
    Date_entree DATE,
    Salaire FLOAT,
    Role Varchar(50),
    CONSTRAINT pk_personnel PRIMARY KEY (Id_personnel)
);

CREATE TABLE Soigneur (
    Id_soigneur VARCHAR(50),
    Id_zone VARCHAR(50),
    Id_personnel VARCHAR(50),
    Id_soigneurRemplacant VARCHAR(50),
    CONSTRAINT pk_soigneur PRIMARY KEY (Id_soigneur),
    CONSTRAINT fk_soigneur_zone FOREIGN KEY (Id_zone) REFERENCES Zone(Id_zone) ON DELETE CASCADE,
    CONSTRAINT fk_soigneur_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel),
    CONSTRAINT fk_soigneur_remplacant FOREIGN KEY (Id_soigneurRemplacant) REFERENCES Soigneur(Id_soigneur)
);

CREATE TABLE Parraine (
    Id_animal VARCHAR(50),
    Id_visiteur VARCHAR(50),
    Id_contribution VARCHAR(50),
    CONSTRAINT pk_parraine PRIMARY KEY (Id_animal, Id_visiteur, Id_contribution),
    CONSTRAINT fk_parraine_animal FOREIGN KEY (Id_animal) REFERENCES Animal(Id_animal) ON DELETE CASCADE,
    CONSTRAINT fk_parraine_visiteur FOREIGN KEY (Id_visiteur) REFERENCES Visiteur(Id_visiteur),
    CONSTRAINT fk_parraine_contribution FOREIGN KEY (Id_contribution) REFERENCES Contribution(Id_contribution)
);

CREATE TABLE Manage (
    Id_soigneurManageur VARCHAR(50),
    Id_soigneurManage VARCHAR(50),
    CONSTRAINT pk_manage PRIMARY KEY (Id_soigneurManageur, Id_soigneurManage),
    CONSTRAINT fk_manage_manager FOREIGN KEY (Id_soigneurManageur) REFERENCES Soigneur(Id_soigneur),
    CONSTRAINT fk_manage_employe FOREIGN KEY (Id_soigneurManage) REFERENCES Soigneur(Id_soigneur)
);

CREATE TABLE Specialise (
    Id_soigneur VARCHAR(50),
    Nom_latin VARCHAR(50),
    CONSTRAINT pk_specialise PRIMARY KEY (Id_soigneur, Nom_latin),
    CONSTRAINT fk_specialise_soigneur FOREIGN KEY (Id_soigneur) REFERENCES Soigneur(Id_soigneur),
    CONSTRAINT fk_specialise_espece FOREIGN KEY (Nom_latin) REFERENCES Espece(Nom_latin) ON DELETE CASCADE
);

CREATE TABLE Nourriture (
    Id_nourriture VARCHAR(50),
    Id_animal VARCHAR(50),
    Type_Nourriture VARCHAR(50),
    Dose_nourr FLOAT,
    CONSTRAINT pk_nourriture PRIMARY KEY (Id_nourriture),
    CONSTRAINT fk_nourriture_animal FOREIGN KEY (Id_animal) REFERENCES Animal(Id_animal) ON DELETE CASCADE
);

CREATE TABLE Prepare (
    Id_nourriture VARCHAR(50),
    Id_soigneur VARCHAR(50),
    DateNourri DATE,
    CONSTRAINT pk_prepare PRIMARY KEY (Id_nourriture, Id_soigneur, DateNourri),
    CONSTRAINT fk_prepare_nourriture FOREIGN KEY (Id_nourriture) REFERENCES Nourriture(Id_nourriture) ON DELETE CASCADE,
    CONSTRAINT fk_prepare_soigneur FOREIGN KEY (Id_soigneur) REFERENCES Soigneur(Id_soigneur)
);

CREATE TABLE Fait_appel (
    Id_reparation VARCHAR(50),
    Id_prestataire VARCHAR(50),
    CONSTRAINT pk_fait_appel PRIMARY KEY (Id_reparation, Id_prestataire),
    CONSTRAINT fk_fait_appel_reparation FOREIGN KEY (Id_reparation) REFERENCES Reparation(Id_reparation),
    CONSTRAINT fk_fait_appel_prestataire FOREIGN KEY (Id_prestataire) REFERENCES Prestataire(Id_prestataire)
);

CREATE TABLE Effectue (
    Id_personnel VARCHAR(50),
    Id_reparation VARCHAR(50),
    DateDebutRep DATE,
    DateFinRep DATE,
    CONSTRAINT pk_effectue PRIMARY KEY (Id_personnel, Id_reparation),
    CONSTRAINT fk_effectue_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel),
    CONSTRAINT fk_effectue_reparation FOREIGN KEY (Id_reparation) REFERENCES Reparation(Id_reparation)
);

CREATE TABLE Est_faite (
    Id_reparation VARCHAR(50),
    Id_enclos VARCHAR(50),
    CONSTRAINT pk_est_faite PRIMARY KEY (Id_reparation, Id_enclos),
    CONSTRAINT fk_est_faite_reparation FOREIGN KEY (Id_reparation) REFERENCES Reparation(Id_reparation),
    CONSTRAINT fk_est_faite_enclos FOREIGN KEY (Id_enclos) REFERENCES Enclos(Id_enclos) ON DELETE CASCADE
);

CREATE TABLE Particularite (
    Id_particularite VARCHAR(50),
    Nom_particularite VARCHAR(50),
    CONSTRAINT pk_particularite PRIMARY KEY (Id_particularite)
);

CREATE TABLE Possede (
    Id_enclos VARCHAR(50),
    Id_particularite VARCHAR(50),
    CONSTRAINT pk_possede PRIMARY KEY (Id_enclos, Id_particularite),
    CONSTRAINT fk_possede_enclos FOREIGN KEY (Id_enclos) REFERENCES Enclos(Id_enclos) ON DELETE CASCADE,
    CONSTRAINT fk_possede_particularite FOREIGN KEY (Id_particularite) REFERENCES Particularite(Id_particularite)
);

CREATE TABLE Entretient (
    Id_enclos VARCHAR(50),
    Id_personnel VARCHAR(50),
    CONSTRAINT pk_entretient PRIMARY KEY (Id_enclos, Id_personnel),
    CONSTRAINT fk_entretient_enclos FOREIGN KEY (Id_enclos) REFERENCES Enclos(Id_enclos) ON DELETE CASCADE,
    CONSTRAINT fk_entretient_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel)
);

CREATE TABLE Affecte (
    Id_zone VARCHAR(50),
    Id_personnel VARCHAR(50),
    CONSTRAINT pk_affecte PRIMARY KEY (Id_zone, Id_personnel),
    CONSTRAINT fk_affecte_zone FOREIGN KEY (Id_zone) REFERENCES Zone(Id_zone) ON DELETE CASCADE,
    CONSTRAINT fk_affecte_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel)
);

CREATE TABLE Boutique (
    Id_boutique VARCHAR(50),
    Type_boutique VARCHAR(50),
    Nom_boutique VARCHAR(50),
    Id_zone VARCHAR(50),
    Id_personnel VARCHAR(50),
    CONSTRAINT pk_boutique PRIMARY KEY (Id_boutique),
    CONSTRAINT fk_boutique_zone FOREIGN KEY (Id_zone) REFERENCES Zone(Id_zone) ON DELETE CASCADE,
    CONSTRAINT fk_boutique_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel)
);

CREATE TABLE Chiffre_d_affaire (
    Id_CA VARCHAR(50),
    Montant_CA FLOAT,
    Id_boutique VARCHAR(50),
    Date_CA DATE,
    CONSTRAINT pk_chiffre_affaire PRIMARY KEY (Id_CA),
    CONSTRAINT fk_ca_boutique FOREIGN KEY (Id_boutique) REFERENCES Boutique(Id_boutique) ON DELETE CASCADE,
    CONSTRAINT chiffreUnique UNIQUE(Id_boutique, Date_CA)
);

CREATE TABLE Est_employe (
    Id_boutique VARCHAR(50),
    Id_personnel VARCHAR(50),
    CONSTRAINT pk_est_employe PRIMARY KEY (Id_boutique, Id_personnel),
    CONSTRAINT fk_est_employe_boutique FOREIGN KEY (Id_boutique) REFERENCES Boutique(Id_boutique) ON DELETE CASCADE,
    CONSTRAINT fk_est_employe_personnel FOREIGN KEY (Id_personnel) REFERENCES Personnel(Id_personnel)
);



-- Création d'une vue affichant les détails des animaux (id, nom, poids, espèce et enclos).
CREATE VIEW Vue_Animaux_Details (IDA,NomAn,Poids,NomEspece,Enclos) 
AS SELECT  
a.Id_animal, 
a.nomAnimal, 
a.Poids, 
e.Nom_usuel, 
en.Id_enclos 
FROM Animal a, Espece e, Enclos en 
WHERE a.Nom_latin = e.Nom_latin 
AND a.Id_enclos = en.Id_enclos;
