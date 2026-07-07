<?php
session_start();
require_once 'connexion_bd.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['id'];
$sql = "SELECT * FROM publications WHERE etudiants_id = ?";
$stmt = mysqli_prepare($req, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mes publications</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Mes publications</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="publication">
                <h2><?= htmlspecialchars($row['titre']) ?></h2>
                <p><?= htmlspecialchars($row['contenu']) ?></p>
                <a href="update_publication.php?id=<?= $row['id'] ?>">Modifier</a>
                <form action="supprimer_publication.php" method="post" style="display:inline">
                    <input type="hidden" name="publication_id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="val1" value="1">
                    <button type="submit">Supprimer</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Vous n'avez aucune publication.</p>
    <?php endif; ?>
    <button type="button" onclick="location.href='dashbord.php'">Retour</button>
        <button type="button" class="back-to-top" id="backToTop" aria-label="Retour en haut">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5"></path>
            <path d="M5 12l7-7 7 7"></path>
        </svg>
    </button>

    <script>
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('is-visible', window.scrollY > 300);
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>

</body>
</html>