<?php
    require_once 'connexion_bd.php';
            session_start();

if (!isset($_SESSION['id'])) {
        header('Location: connexion.php');
        exit();
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $titre = $_POST['titre'];
        $contenu = $_POST['contenu'];
        $date_creation = $_POST['date_creation'];

        $sql = "INSERT INTO publications (titre, contenu, date_creation, etudiants_id) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($req, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $titre, $contenu, $date_creation, $_SESSION['id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header('Location: dashbord.php');
        exit();
}
?>