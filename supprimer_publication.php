<?php
session_start();
require_once 'connexion_bd.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

if (isset($_POST['val1'])) {
    $_SESSION['etape_suppression'] = true;
    $_SESSION['publication_id'] = $_POST['publication_id'];
}

if (isset($_POST['val2']) && isset($_SESSION['etape_suppression'])) {
    $pub_id = $_SESSION['publication_id'];
    $sql = "DELETE FROM publications WHERE id = ? AND etudiants_id = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $pub_id, $_SESSION['id']);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        unset($_SESSION['etape_suppression']);
        header("Location: mes_publication.php");
        exit;
    } else {
        $message = "Erreur lors de la suppression de la publication.";
        unset($_SESSION['etape_suppression']);
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>supprimer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php if (isset($message)): ?>
        <p><?= $message ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['etape_suppression'])): ?>
        <!-- Étape 2 : demander confirmation -->
        <section class="confirmer-pub">
            <form action="supprimer_publication.php" method="post">
                <input type="hidden" name="val2" value="confirmer la suppression">
                <button type="submit">Confirmer la suppression de la publication</button>
            </form>
        </section>
    <?php else: ?>
        <p>Retournez à <a href="mes_publication.php">mes publications</a> pour supprimer une publication.</p>
    <?php endif; ?>

</body>
</html>