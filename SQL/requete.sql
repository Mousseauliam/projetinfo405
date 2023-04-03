--Liste étudiant inscrit

SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;

--éleves qui ont la moyenne
SELECT nom,prenom,moyenne FROM (SELECT CASE WHEN moyenne>=10 THEN Nom END as nom,CASE WHEN moyenne>=10 THEN Prenom END as prenom,CASE WHEN moyenne>=10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom


--éleves qui n'ont pas la moyenne
SELECT nom,prenom,moyenne FROM (SELECT CASE WHEN moyenne<10 THEN Nom END as nom,CASE WHEN moyenne<10 THEN Prenom END as prenom,CASE WHEN moyenne<10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom

--toutes les notes des élèves à un CC
--Compléter n°CC 
SELECT Nom,Prenom, Note FROM etudiant e, liaisonEtuCC l WHERE e.Numero_etudiant=l.Numero_etudiant AND l.idControle=$numCC ORDER BY Nom,Prenom;

--toutes les notes d'un éléve
--Compléter nom prenom
SELECT idControle, Note FROM liaisonEtuCC l JOIN etudiant e ON e.Numero_etudiant=l.Numero_etudiant WHERE e.Nom=$nom AND e.Prenom=$prenom;

--toutes les notes d'un groupe de TD pour un CC
--Compléter n°CC et groupe TD
SELECT Nom,Prenom, Note FROM etudiant e, liaisonEtuCC l WHERE e.Numero_etudiant=l.Numero_etudiant AND l.idControle=$numCC AND e.Groupe_de_TD=$groupe ORDER BY Nom,Prenom;

--toutes les notes d'un groupe de TP pour un CC
--Compléter n°CC et groupe TP
SELECT Nom,Prenom, Note FROM etudiant e, liaisonEtuCC l WHERE e.Numero_etudiant=l.Numero_etudiant AND l.idControle=$numCC AND e.Groupe_de_TP=$groupe ORDER BY Nom,Prenom;

--note en fonction de filliere
$filliere
SELECT AVG(Note) FROM liaisonEtuCC as cc JOIN etudiant as etu WHERE cc.Numero_etudiant=etu.Numero_etudiant AND Specialite= $filliere;


--info éléve
SELECT * FROM etudiant where Nom=$nom AND Prenom =$prenom  ;
--Nom et Prénom en variable


--tout les rendu en retard sur une activite
SELECT Nom,Prenom,Date_rendu FROM etudiant e, liaison_etu_act l JOIN activite a ON l.idActivite=a.idActivite JOIN sequence s ON a.Numero_sequence=s.Numero_sequence WHERE e.Numero_etudiant=l.Numero_etudiant AND l.Date_rendu>s.Date_limite AND a.idActivite=$numAct ORDER BY Date_rendu;
--Compléter le numéro d'activité voulue

--tout les rendu conforme d'une activite
SELECT Nom,Prenom,Date_rendu FROM etudiant e, liaison_etu_act l JOIN activite a ON l.idActivite=a.idActivite JOIN sequence s ON a.Numero_sequence=s.Numero_sequence WHERE e.Numero_etudiant=l.Numero_etudiant AND l.Date_rendu<s.Date_limite AND a.idActivite=$numACt ORDER BY Date_rendu;
--Compléter le numéro d'activité voulue

--Tous les non rendus
SELECT Nom,Prenom,Date_rendu FROM etudiant e, liaison_etu_act l JOIN activite a ON l.idActivite=a.idActivite JOIN sequence s ON a.Numero_sequence=s.Numero_sequence WHERE e.Numero_etudiant=l.Numero_etudiant AND l.Date_rendu is NULL AND a.idActivite=$numAct ORDER BY Date_rendu;
--Compléter le numéro d'activité voulue

--tous les rendu d'un éléve en particulier
SELECT a.idActivite, Date_rendu FROM activite a, liaison_etu_act l JOIN etudiant e ON e.Numero_etudiant=l.Numero_etudiant WHERE e.Nom=$nom AND e.Prenom=$prenom AND a.idActivite= l.idActivite ORDER BY a.idActivite;
--Compléter nom,prenom
