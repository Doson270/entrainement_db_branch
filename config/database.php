<?php

// Je me connecte a la base de donnée
function dbConnexion() { 
// je creer des variable avec les données de ma BDD comme le nom et l'emplacement
$host = "localhost";
// le nom de la BDD
$dbname = "entrainement";
// identifiant de connection
$username = "root";
// mdp de connexion
$password = ""; 
// port
$port = 3306;
// encodage
$charset = "utf8mb4";

// je fait un try catch de ma connexion a la bdd pour securiser au cas ou mon code n'est pas bon 

try {
    // Mes parametres de connexion 
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset;port=$port";
    // je creer mon objet de connexion
    // Je creer un objet "pdo = newPDO" et je lui injecte les information
    //  que je souhaite et je lui modifie un attribut avec set attribut
    $pdo = new PDO($dsn, $username, $password);
    // comment recuperer les données
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // comment me renvoyer les données
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // une fois que la connexion est effectué il me renvoie ma connexion
    return $pdo;
    // Le catch qui renvoie mes erreurs eventuelle 
    } catch (PDOExeption $e) {
        // si un probleme est detecté on dit d'arreter la lecture du code avec die 
        // et de me renvoyer l'erreur qui ce trouve dans $e
        die("Error 404". $e->getMessage());
    }
}