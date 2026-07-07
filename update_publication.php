<?php
session_start();
require_once 'connexion_bd.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

// On récupère l'id de la PUBLICATION (pas de l'étudiant)
$pub_id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$pub_id) {
    header('Location: dashbord.php');
    exit();
}

// Si le formulaire a été soumis, on met à jour les données
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'];
    $contenu = $_POST['contenu'];

    $sql = "UPDATE publications SET titre = ?, contenu = ? WHERE id = ? AND etudiants_id = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $titre, $contenu, $pub_id, $_SESSION['id']);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $message = "Publication mise à jour avec succès.";
    } else {
        $message = "Aucune modification effectuée.";
    }
    mysqli_stmt_close($stmt);
}

// On récupère les données actuelles (à jour ou non) pour pré-remplir le formulaire
$sql = "SELECT * FROM publications WHERE id = ? AND etudiants_id = ?";
$stmt = mysqli_prepare($req, $sql);
mysqli_stmt_bind_param($stmt, "ii", $pub_id, $_SESSION['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$publication = mysqli_fetch_assoc($result);

if (!$publication) {
    header('Location: dashbord.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la publication</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="modifier-profil">
        <h1>Modifier ma publication</h1>

        <?php if (isset($message)): ?>
            <p><?= $message ?></p>
        <?php endif; ?>
        <form action="update_publication.php" method="post">
            <input type="hidden" name="id" value="<?= $pub_id ?>">
            <label for="titre">Titre:</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($publication['titre']) ?>" required>
            <label for="contenu">Contenu:</label>
            <textarea id="contenu" name="contenu" required><?= htmlspecialchars($publication['contenu']) ?></textarea>
            <button type="submit">Publier</button>
        </form>
        <button type="button" onclick="location.href='mes_publication.php'">Retour</button>
    </section>
</body>
</html>