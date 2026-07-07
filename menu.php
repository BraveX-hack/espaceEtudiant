<button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="dashboardMenu">
    <span></span>
    <span></span>
    <span></span>
</button>
<nav class="dashboard-menu" id="dashboardMenu">
    <ul>
        <li><a href="changer_mdp.php">Changer mot de passe</a></li>
        <li><a href="supprimer.php">Supprimer mon compte</a></li>
        <li><a href="deconnexion.php">Se déconnecter</a></li>
    </ul>
</nav>
<script>
    const menuToggle = document.getElementById('menuToggle');
    const dashboardMenu = document.getElementById('dashboardMenu');
    menuToggle.addEventListener('click', () => {
        const isOpen = dashboardMenu.classList.toggle('is-open');
        menuToggle.classList.toggle('is-active', isOpen);
        menuToggle.setAttribute('aria-expanded', isOpen);
    });
</script>