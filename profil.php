<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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

    <section class="profil">
        <h1>Mon Profil</h1>
        <div class="profil-nom">
            <p><strong>Nom :</strong> <?= htmlspecialchars($etudiant['nom']) ?></p>
        </div>
        <div class="profil-prenom">
            <p><strong>Prénom :</strong> <?= htmlspecialchars($etudiant['prenom'])   ?></p>
        </div>
        <div class="profil-email">
            <p><strong>Email :</strong> <?= htmlspecialchars($etudiant['email']) ?></p>
        </div>
        <button type="button"  onclick="location.href='modify.php'">Modifier le profil</button>
    </section>
    
