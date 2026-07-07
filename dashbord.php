<?php
session_start();
require_once 'connexion_bd.php';

if (!isset($_SESSION['id'])) {
    header('Location: connexion.php');
    exit();
}

$id = $_SESSION['id'];
$sql = "SELECT * FROM etudiants WHERE id = ?";
$stmt = mysqli_prepare($req, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$etudiant = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="topbar">
        <?php include 'menu.php'; ?>
    </div>

    <section class="dashboard-header">
        <h1>Bienvenue, <?= htmlspecialchars($etudiant['nom'].' '.$etudiant['prenom']) ?> </h1>
        <p>Heureux de vous revoir sur votre espace étudiant.</p>
    </section>

    <section class="dashboard-profil">
       <?php include 'profil.php'; ?>
    </section>
    <section class="dashboard-actions">
        <ul>
            <li><a href="creer_publication.php">Créer une publication</a></li>
            <li><a href="mes_publication.php">Gérer mes publications</a></li>
        </ul>
    </section>
    <section class="dashboard-pub">
        <?php include 'liste_publication.php'; ?>
    </section>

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