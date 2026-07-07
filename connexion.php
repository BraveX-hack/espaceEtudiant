<?php
require_once 'connexion_bd.php';

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['mot_de_passe'];

    $sql = "SELECT * FROM etudiants WHERE email = ?";
    $stmt = mysqli_prepare($req, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $etudiant = mysqli_fetch_assoc($result);
        if (password_verify($password, $etudiant['mot_de_passe'])) {
            session_start();
            $_SESSION['id'] = $etudiant['id'];
            header('Location: dashbord.php');
            exit();
        } else {
            $message = "Mot de passe incorrect.";
        }
    } else {
        $message = "Email non trouvé.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>
        <h1>Connexion</h1>
        <?php if ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        <form action="connexion.php" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="mot_de_passe" required>
            <button type="submit">Se connecter</button>
            <p>Vous n'avez pas de compte ? <a href="inscription.php">S'inscrire</a></p>
        </form>
    </section>
</body>
</html>