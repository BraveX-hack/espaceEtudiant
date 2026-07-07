<?php
session_start();
require_once 'connexion_bd.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['id'];

// Si le formulaire a été soumis, on met à jour les données
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    $sql = "UPDATE etudiants SET nom = ?, prenom = ?, email = ? WHERE id = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nom, $prenom, $email, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $message = "Profil mis à jour avec succès.";
    } else {
        $message = "Aucune modification effectuée.";
    }
    mysqli_stmt_close($stmt);
}

// On récupère les données actuelles (à jour ou non) pour pré-remplir le formulaire
$sql = "SELECT * FROM etudiants WHERE id = ?";
$stmt = mysqli_prepare($req, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$etudiant = mysqli_fetch_assoc($result);

if (!$etudiant) {
    session_destroy();
    header('Location: connexion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="modifier-profil">
        <h1>Modifier mon profil</h1>

        <?php if (isset($message)): ?>
            <p><?= $message ?></p>
        <?php endif; ?>

        <form action="modify.php" method="post">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>" required>

            <button type="submit">Enregistrer les modifications</button>
        </form>

        <button type="button" onclick="location.href='dashbord.php'">Retour au profil</button>
    </section>
</body>
</html>