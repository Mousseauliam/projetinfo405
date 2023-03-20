DROP TABLE IF EXISTS etudiant;

CREATE TABLE etudiant(
    Numero_etudiant integer,
    Nom varchar(20),
    Prenom varchar(20),
    Genre varchar(1),
    Groupe_de_TD varchar(1),
    Groupe_de_TP varchar(2),
    Adresse_de_courriel varchar(50)
    );