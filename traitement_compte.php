<?php
require_once 'connexion_bd.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    if ($_POST['mot_de_passe'] !== $_POST['confirm_password']) {
        $_SESSION['message'] = "Les mots de passe ne correspondent pas.";
        header('Location: inscription.php');
        exit();
    }

    $password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
    $date_creation = date('Y-m-d H:i:s');

    $sql = "INSERT INTO etudiants (nom, prenom, email, mot_de_passe, date_creation) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $nom, $prenom, $email, $password, $date_creation);

    if (mysqli_stmt_execute($stmt)) {
        
        mysqli_stmt_close($stmt);
        header('Location: connexion.php');
        exit();
    } else {
        $_SESSION['message'] = "Erreur lors de la création du compte.";
        mysqli_stmt_close($stmt);
        header('Location: inscription.php');
        exit();
    }
}