<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publication</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>
        <h1>Publication</h1>
        <form action="traitement_publication.php" method="post">
            <label for="titre">Titre:</label>
            <input type="text" id="titre" name="titre" required>
            <label for="contenu">Contenu:</label>
            <textarea id="contenu" name="contenu" required></textarea>
            <label for="date">Date</label>
            <input type="date" id="date" name="date_creation" required>
            <button type="submit">Publier</button>
        </form>
    </section>
    <button type="button" onclick="location.href='dashbord.php'">Retour</button>

</body>
</html>
<script>
    // Récupérer la date actuelle
    const today = new Date().toISOString().split('T')[0];
    // Définir la valeur par défaut de l'input date sur la date actuelle
    document.getElementById('date').value = today;
    //la date doit etre superieur ou egale a la date actuelle
    document.getElementById('date').setAttribute('min', today);

</script>