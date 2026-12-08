INSERT INTO Espece VALUES ('Panthera_leo','Lion','Oui');
INSERT INTO Espece VALUES ('Elephas_maximus','Elephant','Oui');
INSERT INTO Espece VALUES ('Gorilla_gorilla','Gorille','Oui');
INSERT INTO Espece VALUES ('Ailuropoda_melanoleuca','Panda','Oui');
INSERT INTO Espece VALUES ('Cervus_elaphus','Cerf','Non');
INSERT INTO Espece VALUES ('Lupus','Loup','Non');

INSERT INTO Cohabiter VALUES ('Panthera_leo','Gorilla_gorilla');
INSERT INTO Cohabiter VALUES ('Elephas_maximus','Ailuropoda_melanoleuca');
INSERT INTO Cohabiter VALUES ('Gorilla_gorilla','Cervus_elaphus');
INSERT INTO Cohabiter VALUES ('Panthera_leo','Cervus_elaphus');
INSERT INTO Cohabiter VALUES ('Elephas_maximus','Cervus_elaphus');

INSERT INTO Zone VALUES ('Z01','Savane');
INSERT INTO Zone VALUES ('Z02','Jungle');
INSERT INTO Zone VALUES ('Z03','Forêt');
INSERT INTO Zone VALUES ('Z04','Montagne');
INSERT INTO Zone VALUES ('Z05','Aquarium');

INSERT INTO Enclos VALUES ('E01',10,20,500,'Z01');
INSERT INTO Enclos VALUES ('E02',15,25,300,'Z02');
INSERT INTO Enclos VALUES ('E03',12,22,400,'Z03');
INSERT INTO Enclos VALUES ('E04',18,28,200,'Z04');
INSERT INTO Enclos VALUES ('E05',14,24,350,'Z05');

INSERT INTO Animal VALUES ('A01','Simba',200,'Carnivore',TO_DATE('12/06/2018','DD/MM/YYYY'),'Oui','Panthera_leo',NULL,NULL,'E01');
INSERT INTO Animal VALUES ('A02','Dumbo',5000,'Herbivore',TO_DATE('20/03/2010','DD/MM/YYYY'),'Non','Elephas_maximus',NULL,NULL,'E02');
INSERT INTO Animal VALUES ('A03','Koko',150,'Herbivore',TO_DATE('15/08/2012','DD/MM/YYYY'),'Oui','Gorilla_gorilla',NULL,NULL,'E02');
INSERT INTO Animal VALUES ('A04','Po',100,'Herbivore',TO_DATE('05/12/2015','DD/MM/YYYY'),'Oui','Ailuropoda_melanoleuca',NULL,NULL,'E04');
INSERT INTO Animal VALUES ('A05','Bambi',80,'Herbivore',TO_DATE('10/11/2016','DD/MM/YYYY'),'Oui','Cervus_elaphus',NULL,NULL,'E03');

INSERT INTO Soin VALUES ('S01','A01','Vaccin',5);
INSERT INTO Soin VALUES ('S02','A02','Checkup',10);
INSERT INTO Soin VALUES ('S03','A03','Vitamines',2);
INSERT INTO Soin VALUES ('S04','A04','Dentiste',1.5);
INSERT INTO Soin VALUES ('S05','A05','Vaccin',3);

INSERT INTO Veterinaire VALUES ('V01','0123456789','Dupont','Jean','29 Rue St Leu');
INSERT INTO Veterinaire VALUES ('V02','0987654321','Martin','Claire','10 Rue de la république');
INSERT INTO Veterinaire VALUES ('V03','0112233445','Bernard','Luc','12 Rue des trois cailloux');
INSERT INTO Veterinaire VALUES ('V04','0223344556','Petit','Marie','17 Rue de la paix');
INSERT INTO Veterinaire VALUES ('V05','0334455667','Moreau','Paul','58 Rue de la promenade');

INSERT INTO Realise1 VALUES ('V01','S01','A01',TO_DATE('12/01/2023','DD/MM/YYYY'));
INSERT INTO Realise1 VALUES ('V02','S02','A02',TO_DATE('15/02/2023','DD/MM/YYYY'));
INSERT INTO Realise1 VALUES ('V03','S03','A03',TO_DATE('20/03/2023','DD/MM/YYYY'));
INSERT INTO Realise1 VALUES ('V04','S04','A04',TO_DATE('05/04/2023','DD/MM/YYYY'));
INSERT INTO Realise1 VALUES ('V05','S05','A05',TO_DATE('10/05/2023','DD/MM/YYYY'));

INSERT INTO Visiteur VALUES ('VIS01','Durand','Alice');
INSERT INTO Visiteur VALUES ('VIS02','Lemoine','Bob');
INSERT INTO Visiteur VALUES ('VIS03','Carre','Clara');
INSERT INTO Visiteur VALUES ('VIS04','Faure','David');
INSERT INTO Visiteur VALUES ('VIS05','Gautier','Eva');

INSERT INTO Prestation VALUES ('P01','Guide');
INSERT INTO Prestation VALUES ('P02','Snack');
INSERT INTO Prestation VALUES ('P03','Boutique');
INSERT INTO Prestation VALUES ('P04','Spectacle');
INSERT INTO Prestation VALUES ('P05','Atelier');

INSERT INTO Contribution VALUES ('C01','Or');
INSERT INTO Contribution VALUES ('C02','Argent');
INSERT INTO Contribution VALUES ('C03','Bronze');
INSERT INTO Contribution VALUES ('C04','Or');
INSERT INTO Contribution VALUES ('C05','Argent');

INSERT INTO Donne VALUES ('C01','P01');
INSERT INTO Donne VALUES ('C02','P02');
INSERT INTO Donne VALUES ('C03','P03');
INSERT INTO Donne VALUES ('C04','P04');
INSERT INTO Donne VALUES ('C05','P05');

INSERT INTO Reparation VALUES ('R01','Cloture');
INSERT INTO Reparation VALUES ('R02','Toit');
INSERT INTO Reparation VALUES ('R03','Enclos');
INSERT INTO Reparation VALUES ('R04','Vitres');
INSERT INTO Reparation VALUES ('R05','Portail');
INSERT INTO Reparation VALUES ('R06','Aquarium');

INSERT INTO Prestataire VALUES ('PR01','Durand','Alex','0123456789','Electricien');
INSERT INTO Prestataire VALUES ('PR02','Moreau','Sophie','0987654321','Menuisier');
INSERT INTO Prestataire VALUES ('PR03','Leroy','Marc','0112233445','Peintre');
INSERT INTO Prestataire VALUES ('PR04','Petit','Claire','0223344556','Vitrier');
INSERT INTO Prestataire VALUES ('PR05','Bernard','Paul','0334455667','Macon');
INSERT INTO Prestataire VALUES ('PR06','Grand','Melissa','0276312561','Réparateur d''aquarium');

INSERT INTO Personnel VALUES ('PE01','Smith','John','pass123',TO_DATE('10/01/2020','DD/MM/YYYY'),2500,'Directeur de zoo');
INSERT INTO Personnel VALUES ('PE02','Doe','Jane','pass456',TO_DATE('20/05/2019','DD/MM/YYYY'),2700,'Soigneur');
INSERT INTO Personnel VALUES ('PE03','Brown','Alice','pass789',TO_DATE('15/03/2021','DD/MM/YYYY'),2600,'Reparateur');
INSERT INTO Personnel VALUES ('PE04','Johnson','Bob','pass321',TO_DATE('01/07/2022','DD/MM/YYYY'),2400,'Responsable boutique');
INSERT INTO Personnel VALUES ('PE05','Miller','Clara','pass654',TO_DATE('12/09/2018','DD/MM/YYYY'),2800,'Employe de boutique');

INSERT INTO Soigneur VALUES ('S01','Z01','PE01',NULL);
INSERT INTO Soigneur VALUES ('S02','Z02','PE02',NULL);
INSERT INTO Soigneur VALUES ('S03','Z02','PE03','S01');
INSERT INTO Soigneur VALUES ('S04','Z04','PE04',NULL);
INSERT INTO Soigneur VALUES ('S05','Z03','PE05',NULL);

INSERT INTO Parraine VALUES ('A01','VIS01','C01');
INSERT INTO Parraine VALUES ('A02','VIS02','C02');
INSERT INTO Parraine VALUES ('A03','VIS03','C03');
INSERT INTO Parraine VALUES ('A04','VIS04','C04');
INSERT INTO Parraine VALUES ('A05','VIS05','C05');

INSERT INTO Manage VALUES ('S01','S02');
INSERT INTO Manage VALUES ('S01','S03');
INSERT INTO Manage VALUES ('S04','S05');
INSERT INTO Manage VALUES ('S02','S03');
INSERT INTO Manage VALUES ('S03','S05');

INSERT INTO Specialise VALUES ('S01','Panthera_leo');
INSERT INTO Specialise VALUES ('S02','Elephas_maximus');
INSERT INTO Specialise VALUES ('S01','Gorilla_gorilla');
INSERT INTO Specialise VALUES ('S03','Gorilla_gorilla');
INSERT INTO Specialise VALUES ('S01','Elephas_maximus');
INSERT INTO Specialise VALUES ('S04','Ailuropoda_melanoleuca');
INSERT INTO Specialise VALUES ('S01','Ailuropoda_melanoleuca');
INSERT INTO Specialise VALUES ('S05','Cervus_elaphus');
INSERT INTO Specialise VALUES ('S01','Cervus_elaphus');
INSERT INTO Specialise VALUES ('S01','Lupus');

INSERT INTO Nourriture VALUES ('N01','A01','Viande',5);
INSERT INTO Nourriture VALUES ('N02','A02','Fruits',50);
INSERT INTO Nourriture VALUES ('N03','A03','Banane',10);
INSERT INTO Nourriture VALUES ('N04','A04','Bambou',15);
INSERT INTO Nourriture VALUES ('N05','A05','Herbe',8);
INSERT INTO Nourriture VALUES ('N06','A02','Herbe',50);

INSERT INTO Prepare VALUES ('N01','S01',TO_DATE('05/01/2023','DD/MM/YYYY'));
INSERT INTO Prepare VALUES ('N02','S02',TO_DATE('06/01/2023','DD/MM/YYYY'));
INSERT INTO Prepare VALUES ('N03','S03',TO_DATE('07/01/2023','DD/MM/YYYY'));
INSERT INTO Prepare VALUES ('N04','S04',TO_DATE('08/01/2023','DD/MM/YYYY'));
INSERT INTO Prepare VALUES ('N05','S05',TO_DATE('09/01/2023','DD/MM/YYYY'));

INSERT INTO Fait_appel VALUES ('R06','PR06');

INSERT INTO Effectue VALUES ('PE01','R01',TO_DATE('01/01/2023','DD/MM/YYYY'),TO_DATE('05/01/2023','DD/MM/YYYY'));
INSERT INTO Effectue VALUES ('PE02','R02',TO_DATE('01/02/2023','DD/MM/YYYY'),TO_DATE('06/02/2023','DD/MM/YYYY'));
INSERT INTO Effectue VALUES ('PE03','R03',TO_DATE('01/03/2023','DD/MM/YYYY'),TO_DATE('04/03/2023','DD/MM/YYYY'));
INSERT INTO Effectue VALUES ('PE04','R04',TO_DATE('01/04/2023','DD/MM/YYYY'),TO_DATE('03/04/2023','DD/MM/YYYY'));
INSERT INTO Effectue VALUES ('PE05','R05',TO_DATE('01/05/2023','DD/MM/YYYY'),TO_DATE('05/05/2023','DD/MM/YYYY'));

INSERT INTO Est_faite VALUES ('R01','E01');
INSERT INTO Est_faite VALUES ('R02','E02');
INSERT INTO Est_faite VALUES ('R03','E03');
INSERT INTO Est_faite VALUES ('R04','E04');
INSERT INTO Est_faite VALUES ('R05','E05');

INSERT INTO Particularite VALUES ('PT01','Ruisseau');
INSERT INTO Particularite VALUES ('PT02','Rochers');
INSERT INTO Particularite VALUES ('PT03','Arbres');
INSERT INTO Particularite VALUES ('PT04','Pont');
INSERT INTO Particularite VALUES ('PT05','Cascade');

INSERT INTO Possede VALUES ('E01','PT01');
INSERT INTO Possede VALUES ('E02','PT02');
INSERT INTO Possede VALUES ('E03','PT03');
INSERT INTO Possede VALUES ('E04','PT04');
INSERT INTO Possede VALUES ('E05','PT05');

INSERT INTO Entretient VALUES ('E01','PE01');
INSERT INTO Entretient VALUES ('E02','PE02');
INSERT INTO Entretient VALUES ('E03','PE03');
INSERT INTO Entretient VALUES ('E04','PE04');
INSERT INTO Entretient VALUES ('E05','PE05');

INSERT INTO Affecte VALUES ('Z01','PE01');
INSERT INTO Affecte VALUES ('Z02','PE02');
INSERT INTO Affecte VALUES ('Z03','PE03');
INSERT INTO Affecte VALUES ('Z04','PE04');
INSERT INTO Affecte VALUES ('Z05','PE05');

INSERT INTO Boutique VALUES ('B01','Souvenirs','Boutique1','Z01','PE01');
INSERT INTO Boutique VALUES ('B02','Snacks','Boutique2','Z02','PE02');
INSERT INTO Boutique VALUES ('B03','Souvenirs','Boutique3','Z03','PE03');
INSERT INTO Boutique VALUES ('B04','Snacks','Boutique4','Z04','PE04');
INSERT INTO Boutique VALUES ('B05','Souvenirs','Boutique5','Z05','PE05');

INSERT INTO Chiffre_d_affaire VALUES ('CA01',1000,'B01', TO_DATE('12/01/2022', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA02',1500,'B02', TO_DATE('07/04/2017', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA03',2000,'B03', TO_DATE('27/02/2016', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA04',2500,'B04', TO_DATE('07/04/2017', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA05',3000,'B05', TO_DATE('16/08/2023', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA06',2000,'B01', TO_DATE('07/04/2017', 'DD/MM/YYYY'));
INSERT INTO Chiffre_d_affaire VALUES ('CA07',1150,'B05', TO_DATE('07/04/2017', 'DD/MM/YYYY'));

INSERT INTO Est_employe VALUES ('B01','PE01');
INSERT INTO Est_employe VALUES ('B02','PE02');
INSERT INTO Est_employe VALUES ('B03','PE03');
INSERT INTO Est_employe VALUES ('B04','PE04');
INSERT INTO Est_employe VALUES ('B05','PE05');
INSERT INTO Est_employe VALUES ('B05','PE01');
INSERT INTO Est_employe VALUES ('B04','PE02');
INSERT INTO Est_employe VALUES ('B04','PE05');
INSERT INTO Est_employe VALUES ('B01','PE05');
INSERT INTO Est_employe VALUES ('B02','PE03');

commit;
