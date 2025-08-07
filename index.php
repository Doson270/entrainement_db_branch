<?php
require_once "config/database.php";
$messageerrors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = htmlspecialchars(trim($_POST["username"] ?? "" ));
    $email = htmlspecialchars(trim($_POST["email"] ?? "" ));
    $password = $_POST["password"] ?? "";
    $confirmpassword = $_POST["confirmpassword"]?? "";
// je creer les differentes conditions pour mes identifiants 
if (empty($username)) {
    $messageerrors[] = "Veuillez remplir le champ username";
}
    elseif (strlen($username) < 5) {
    $messageerrors[] = "Username trop court";
    }
    elseif (strlen($username) > 55) { 
    $messageerrors[] = "Usernam trop long";
    }
    if (empty($email)) {
        $messageerrors[] = "Veuillez remplir votre E-mail";
    }
    elseif (!filter_var($email , FILTER_VALIDATE_EMAIL)) {
        $messageerrors[] = "E-mail incorrecte";
    }
    if (empty($password)) {
        $messageerrors[] = "Veuillez saisir un mot de passe valide";
    }
    elseif (strlen($password)< 10){
        $messageerrors[] = "Mot de passe trop court";

    }
    elseif ($password !== $confirmpassword){
        $messageerrors[] = "Les mots de passes de correspendent pas";
    }
$errors = [];
// Si erreurs est vide alors tu te connecte a la base de donnée 
if (empty($errors)) {
    $pdo = dbConnexion();
    // On verifie si l'email est untilisé ou non avec une commande mySQL
    $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    // Ensuite on execute cette commande 
    $checkEmail->execute([$email]);
    // Si je recupere quelque chose dans check email c'est qu'il existe deja 
        if ($checkEmail->rowcount() > 0){ 
        // donc je renvoe un message d'erreurs 
        $errors[] = "email deja validé";
        // Dans le cas ou tout va bien 
        }else{
        // je crypte mes password 
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        // foncgion qui permet d'ajouter une users a ma bdd
        $insertUsers = $pdo->prepare("INSERT INTO users(username, email, password) VALUES (?, ?, ?)");
        $insertUsers->execute([$username, $email, $hashPassword]);

        echo "Utilisateur ajouté avec succés";
        }
    }
}





?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrainement_PHP_register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="POST">
  <label for="username">Nom d'utilisateur :</label><br>
  <input type="text" id="username" name="username" required>

  <label for="email">Adresse e-mail :</label><br>
  <input type="email" id="email" name="email" required>

  <label for="password">Mot de passe :</label><br>
  <input type="password" id="password" name="password" required>

  <label for="confirmpassword">Confirmer le mot de passe :</label><br>
  <input type="password" id="confirmpassword" name="confirmpassword" required>

  <button type="submit" value="valider">S'inscrire</button>
</form>
</body>
</html>