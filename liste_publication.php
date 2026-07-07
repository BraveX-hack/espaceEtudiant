<?php
require_once 'connexion_bd.php';

$sql = "SELECT p.*, e.nom, e.prenom
        FROM publications p
        JOIN etudiants e ON p.etudiants_id = e.id";
$result = mysqli_query($req, $sql);
?>
    <section class="liste-publication">
        <h1>Liste des publications</h1>
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="publication">
                <h2 class="titre-p"><?= htmlspecialchars($row['titre']) ?></h2>
                <p class="contenu-p"><?= htmlspecialchars($row['contenu']) ?></p>
                <p class="auteur-p"><strong>Auteur :</strong> <?= htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) ?></p>
                <p class="date-p"><strong>Date :</strong> <?= htmlspecialchars($row['date_creation']) ?></p>
            </div>
        <?php
    }
} else {
    echo "<p>Aucune publication trouvée.</p>";
}
    ?>
    </section>