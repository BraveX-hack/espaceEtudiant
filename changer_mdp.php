<?php
session_start();
require_once 'connexion_bd.php';
if (!isset($_SESSION['id'])) {
header('Location: connexion.php');
exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['id'];
    $ancien_mdp = $_POST['ancien_mdp'];
    $nouveau_mdp = $_POST['nouveau_mdp'];
    $confirmation_mdp = $_POST['confirmation_mdp'];

    // Vérifier que l'ancien mot de passe est correct
    $sql = "SELECT mot_de_passe FROM etudiants WHERE id = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
if(!$user) {
        header('Location: connexion.php');
        exit(); 
    }
    if (password_verify($ancien_mdp, $user['mot_de_passe'])) {
        // Vérifier que les deux nouveaux mots de passe correspondent
        if ($nouveau_mdp === $confirmation_mdp) {
            // Mettre à jour le mot de passe
            $hashed_password = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
            $sql = "UPDATE etudiants SET mot_de_passe = ? WHERE id = ?";
            $stmt = mysqli_prepare($req, $sql);
            mysqli_stmt_bind_param($stmt, "si", $hashed_password, $id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $message = "Mot de passe mis à jour avec succès.";
            } else {
                $message = "Erreur lors de la mise à jour du mot de passe.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "Les nouveaux mots de passe ne correspondent pas.";
        }
    } else {
        $message = "L'ancien mot de passe est incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Changer de mot de passe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php if (isset($message)): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <form action="changer_mdp.php" method="post">
        <label for="ancien_mdp">Ancien mot de passe :</label>
        <input type="password" id="ancien_mdp" name="ancien_mdp" required>

        <label for="nouveau_mdp">Nouveau mot de passe :</label>
        <input type="password" id="nouveau_mdp" name="nouveau_mdp" required>

        <label for="confirmation_mdp">Confirmer le nouveau mot de passe :</label>
        <input type="password" id="confirmation_mdp" name="confirmation_mdp" required>

        <button type="submit">Changer le mot de passe</button>
    </form>
    <button type="button" onclick="location.href='dashbord.php'">Retour</button>

</body>
</html>