<<<<<<< HEAD

=======
>>>>>>> main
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

<<<<<<< HEAD
=======

>>>>>>> main
DROP TABLE IF EXISTS sequence;

CREATE TABLE sequence(
    Numero_sequence integer AUTO_INCREMENT primary key,
    Date_limite DATETIME
    );

<<<<<<< HEAD
=======

>>>>>>> main
DROP TABLE IF EXISTS activite;

CREATE TABLE activite(
    idActivite integer AUTO_INCREMENT primary key,
    type varchar(20),
    Numero_sequence integer,
    CONSTRAINT fk_activite_sequence FOREIGN KEY (Numero_sequence) REFERENCES sequence (Numero_sequence) ON DELETE CASCADE
    );   

<<<<<<< HEAD
=======

>>>>>>> main
DROP TABLE IF EXISTS controle;

CREATE TABLE controle(
    idControle integer AUTO_INCREMENT primary key,
    nom VARCHAR(20)
    );   
<<<<<<< SQL/schema.sql


=======
    

>>>>>>> SQL/schema.sql
DROP TABLE IF EXISTS liaisonEtuCC;

CREATE TABLE liaisonEtuCC(
    Numero_etudiant integer,
    idControle integer,
    Note float,
    CONSTRAINT pk_liaisonEtuCC PRIMARY KEY (Numero_etudiant,idControle),
    CONSTRAINT fk_liaisonEtuCC_etudiant FOREIGN KEY (Numero_etudiant) REFERENCES etudiant (Numero_etudiant),
    CONSTRAINT fk_liaisonEtuCC_controle FOREIGN KEY (idControle) REFERENCES controle (idControle)
    );   
<<<<<<< SQL/schema.sql
=======
>>>>>>> SQL/schema.sql

CREATE TABLE liaison_etu_act(
    Numero_etudiant integer,
    idActivite integer,
    Date_rendu Date,
    CONSTRAINT pk_liaison_etu_act PRIMARY KEY (Numero_etudiant,idActivite),
    CONSTRAINT fk_liaison_etu_act_etudiant FOREIGN KEY (Numero_etudiant) REFERENCES etudiant (Numero_etudiant),
    CONSTRAINT fk_liaison_etu_act_activite FOREIGN KEY (idActivite) REFERENCES activite (idActivite));