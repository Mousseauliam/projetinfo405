--Creation de la classe etudiant
DROP TABLE IF EXISTS etudiant;

CREATE TABLE etudiant(
    Numero_etudiant integer primary key,
    Nom varchar(20),
    Prenom varchar(20),
    Genre varchar(1),
    Groupe_de_TD varchar(1),
    Groupe_de_TP varchar(2),
    Adresse_de_courriel varchar(50)
    );

--Creation de la classe sequence
DROP TABLE IF EXISTS sequence;

CREATE TABLE sequence(
    Numero_sequence integer AUTO_INCREMENT primary key,
    Date_limite DATETIME
    );

--Creation de la classe activité
DROP TABLE IF EXISTS activite;

CREATE TABLE activite(
    idActivite integer AUTO_INCREMENT primary key,
    type varchar(20),
    Numero_sequence integer,
    CONSTRAINT fk_activite_sequence FOREIGN KEY (Numero_sequence) REFERENCES sequence (Numero_sequence)
    );   

--Creation de la classe controle
DROP TABLE IF EXISTS controle;

CREATE TABLE controle(
    idControle integer AUTO_INCREMENT primary key,
    nom VARCHAR(20)
    );   
    
--Creation de la classe de liaison etudiant/controle
DROP TABLE IF EXISTS liaisonEtuCC;

CREATE TABLE liaisonEtuCC(
    Numero_etudiant integer,
    idControle integer,
    Note float,
    CONSTRAINT pk_liaisonEtuCC PRIMARY KEY (Numero_etudiant,idControle),
    CONSTRAINT fk_liaisonEtuCC_etudiant FOREIGN KEY (Numero_etudiant) REFERENCES etudiant (Numero_etudiant),
    CONSTRAINT fk_liaisonEtuCC_controle FOREIGN KEY (idControle) REFERENCES controle (idControle)
    );   
