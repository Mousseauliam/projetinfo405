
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

DROP TABLE IF EXISTS sequence;

CREATE TABLE sequence(
    Numero_sequence integer AUTO_INCREMENT primary key,
    Date_limite DATETIME
    );

DROP TABLE IF EXISTS activite;

CREATE TABLE activite(
    idActivite integer AUTO_INCREMENT primary key,
    type varchar(20),
    Numero_sequence integer,
    CONSTRAINT fk_activite_sequence FOREIGN KEY (Numero_sequence) REFERENCES sequence (Numero_sequence) ON DELETE CASCADE
    );   

DROP TABLE IF EXISTS controle;

CREATE TABLE controle(
    idControle integer AUTO_INCREMENT primary key,
    nom VARCHAR(20)
    );   