--Liste étudiant inscrit

SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;

--éleves qui ont la moyenne
SELECT nom,prenom,moyenne FROM (SELECT CASE WHEN moyenne>=10 THEN Nom END as nom,CASE WHEN moyenne>=10 THEN Nom END as prenom,CASE WHEN moyenne>=10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom


--éleves qui n'ont pas la moyenne
SELECT nom,prenom,moyenne FROM (SELECT CASE WHEN moyenne<10 THEN Nom END as nom,CASE WHEN moyenne<10 THEN Nom END as prenom,CASE WHEN moyenne<10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom


--toutes les notes d'un éléve/TD/TP/exam



--note en fonction de filliere
$filliere



--info éléve



--tout les rendu en retard sur une activite



--tout les rendu conforme d'une activite



--tous les rendu d'un éléve en particulier


