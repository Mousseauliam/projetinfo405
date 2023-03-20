import csv
import os


#################################################################
## Variables globales 
##################################################################

## Chemin où se trouve le fichier json de nom fichierjson ; fichiersql contiendra le script sql géné


fichiercsv = "info405_projet_data_final_v4.csv"  ## à initialiser avec vos informations
fichiersql = "bdcsv.sql"                         ## à initialiser avec vos informations
chemin="C:/Users/liam/Documents/Polytech/Peip2/projetinfo405"

## Types Mysql
numeric_types = ["BOOLEAN", "INTEGER", "SMALLINT", "DECIMAL", "NUMERIC","FLOAT", "REAL", "INT"]
string_types = ["CHAR", "VARCHAR", "BINARY", "VARBINARY", "BLOB", "TEXT", "ENUM", "SET", "DATE", "TIME", "DATETIME", "TIMESTAMP"]

## Pour créer plusieurs tables, utilier plusieurs variables pour le nom de table à créer et la liste des dictionnaires (nom, type) des colonnes
## Les noms de clés 'nom' et 'type' ne devront pas être modifiés
## Exemple ci-après :

## Le nom qui sera donné à la table sql générée
nomtable1 = "etudiant" ## à initialiser avec vos informations

## Définition des colonnes avec leur nom et leur type sql (cf. varaibles globales numeric_types et string_types
## IMPORTANT : les noms de colonnes doivent correspondre à ceux contenus dans le fichier json
dicocolonnes1 = [{'nom': 'Numero_etudiant', 'type': 'integer'},
             {'nom': 'Nom', 'type': 'varchar(20)'},
             {'nom': 'Prenom', 'type': 'varchar(20)'},
             {'nom': 'Genre', 'type': 'varchar(1)'},
             {'nom': 'Groupe_de_TD', 'type': 'varchar(1)'},
             {'nom': 'Groupe_de_TP', 'type': 'varchar(1)'},
             {'nom': 'Adresse_de_courriel', 'type': 'varchar(50)'}] ## à initialiser avec vos informations

## Les colonnes du fichier json que l'on souhaite extraire ## à initialiser avec vos informations
colonnes1 = ["Numero_etudiant", "Nom","Prenom","Genre","Groupe_de_TD","Groupe_de_TP","Adresse_de_courriel"]  ## doivent correspondre aux colonnes dans le fichier csv

## Les informations pour la création de la table regroupées dans un dictionnaire
table1 = {'nomtable': nomtable1, 'dicocolonnes': dicocolonnes1, 'colonnes': colonnes1} ## à initialiser avec vos informations

nomtable2 = "sequence"

dicocolonnes1 = [{'nom': 'Numero_etudiant', 'type': 'integer'},
             {'nom': 'Nom', 'type': 'varchar(20)'}]


## La liste des tables à générer
tables = [table1]    ## à initialiser avec vos informations


##################################################################
## Fonctions : A NE PAS MODIFIER
##################################################################

## Récupérer une liste de doctionnaires depuis les données du fichier json
def csv2dicolist(chemin, fichiercsv):
    os.chdir(chemin)
    fichier = open(fichiercsv, 'r')
    contenu = csv.DictReader(fichier, delimiter = ',')
    return contenu

def open_file_write_mode(nomfichier):
   fichier = open(nomfichier, "w")
   return fichier

def open_file_append_mode(nomfichier):
    fichier = open(nomfichier, "a")
    return fichier

def close_file(descrfichier):
    descrfichier.close()   

def droprequest(nomtable):
    dropreq = "DROP TABLE IF EXISTS "+nomtable+";"
    return dropreq

def createrequest(nomtable, dicocolonnes):
    createreq = "CREATE TABLE "+nomtable+"("
    for item in dicocolonnes:
        createreq = createreq +item["nom"]+ " "+ item["type"]+","
    createreq = createreq[:len(createreq)-1] + ");"
    return createreq

def is_numeric(t):
    for e in numeric_types:
        #print(t, e)
        if e in t.upper():
            #print("numeric")
            return True

    return False
        
def is_string(t):
    for e in string_types:
        #print(t, e)
        if e in t.upper():
            return True
    return False
        
def type_de(c, dicocolonnes):
    for e in dicocolonnes:
        if e["nom"] == c:
            return e["type"]

def filltablerequest(fichiercsv, nomtable, colonnes, dicocolonnes, fichier):
    contenu = csv2dicolist(chemin, fichiercsv)
    for item in contenu:
        #print(item)
        reqcol = ""
        reqval = ""
        requete = "insert into "+nomtable+"("
        for c in colonnes:
            #print(c, type_de(c, dicocolonnes),item[c])
            reqcol = reqcol+c+","
            if is_numeric(type_de(c, dicocolonnes)):
                reqval = reqval + item[c]+","
            elif is_string(type_de(c, dicocolonnes)):
                reqval = reqval + "'"+item[c]+"'"+","
        reqcol = reqcol[:len(reqcol)-1]
        reqval = reqval[:len(reqval)-1]
        #print(reqcol,reqval)
        requete = requete + reqcol + ") values("
        requete = requete+reqval+");"
        print(requete)
        fichier.write(requete)
        fichier.write("\n")


def generate_sql(csvfile, tables):
    fichier=open_file_write_mode(fichiersql)
    for item in tables:
        dropreq = droprequest(item['nomtable'])
        print(dropreq)
        fichier.write(dropreq)
        fichier.write("\n")
        creareq = createrequest(item['nomtable'], item['dicocolonnes'])
        print(creareq)
        fichier.write(creareq)
        fichier.write("\n")
        fichier=open_file_append_mode(fichiersql)    
        filltablerequest(csvfile, item['nomtable'], item['colonnes'], item['dicocolonnes'], fichier)
    close_file(fichier)


###############################################################################################################
## Programme principal pour la génération du script SQL dans le fichier de sortie fichiersql (variable globale)
###############################################################################################################

generate_sql(fichiercsv, tables)
