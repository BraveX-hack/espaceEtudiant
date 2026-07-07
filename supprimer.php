<?php
require_once 'connexion_bd.php';
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

if (isset($_POST['temp2'])) {
    $id = $_SESSION['id'];
    $sql = "DELETE FROM etudiants WHERE id = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        session_destroy();
        header("Location: connexion.php");
        exit;
    } else {
        $message = "Erreur lors de la suppression de l'utilisateur.";
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer mon compte</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if (isset($message)): ?>
        <p><?= $message ?></p>
    <?php endif; ?>
    <section class="confirmer">
        <form action="supprimer.php" method="post">
            <input type="hidden" name="temp2" value="confirmer la suppression">
            <button type="submit">Confirmer la suppression du compte</button>
        </form>
    </section>
    <button type="button" onclick="location.href='dashbord.php'">Retour</button>
</body>
</html>