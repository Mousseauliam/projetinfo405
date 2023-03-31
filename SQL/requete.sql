--Liste étudiant inscrit

SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;

--éleves qui ont la moyenne



--éleves qui n'ont pas la moyenne



--toutes les notes d'un éléve/TD/TP/exam



--note en fonction de filliere



--info éléve
SELECT * FROM etudiant where Nom=  AND Prenom =  ;
--Nom et Prénom en variable

--tout les rendu en retard sur une activite



--tout les rendu conforme d'une activite
SELECT Nom,Prenom FROM etudiant as e JOIN liaison_etu_act as l ON e.Numero_etudiant=l.Numero_etudiant JOIN activite as a ON l.idActivite=a.idActivite JOIN sequence as s ON a.Numero_sequence=s.Numero_sequence WHERE l.Date_rendu<s.Date_limite AND l.idActivite=       ORDER BY Nom,Prenom;
--Compléter le numéro d'activité voulue

--tous les rendu d'un éléve en particulier


