-- Création de la base de données (si elle n'existe pas)
CREATE DATABASE IF NOT EXISTS carnet_adresses;
USE carnet_adresses;

-- Création de la table contacts
CREATE TABLE contacts(
   Id_contacts INT AUTO_INCREMENT,
   nom VARCHAR(50)  NOT NULL,
   prenom VARCHAR(50)  NOT NULL,
   telephone VARCHAR(20) ,
   email VARCHAR(100) ,
   PRIMARY KEY(Id_contacts),
   UNIQUE(email)
);


-- Insertion de données de test
INSERT INTO contacts (nom, prenom, telephone, email) VALUES
('Dupont', 'Jean', '0123456789', 'jean.dupont@example.com'),
('Martin', 'Sophie', '0987654321', 'sophie.martin@example.com'),
('Lefevre', 'Pierre', '0611223344', 'pierre.lefevre@example.com'),
('Georgiana','Lemke','0671079067','lemke.georgiana@example.net'),
('Bechtelar','Dale','0378855547','merdman@example.com'),
('Fermott','Christopher','0253108232','fchrist@example.org'),
('Adams','Kevin','0540899971','kadams@example.net'),
('Ankunding','Litzy','0657917281','litzy.ankunding@example.org'),
('Schulist','Cindy','0449945060','schulist.cindy@example.com'),
('Sipes','Louvenia','0662007090','sipes.louvenia@example.org'),
('Thiel','Patrick','0518101432','pat.thiel@example.net'),
('Corkery','Marie','0533021696','marie26@example.com'),
('Bednar','Valentin','0661377070','valentin.bednar@example.org');
