<section class="section-nav">
    <nav>
        <div class="menu">
            <button class="button-menu" aria-expanded="false" aria-controls="menu-options"><img class="img-menu" src="Images/button_menu.png"><img></button>
            <div class="menu-content" id="menu-options">
                <a href="index.php">Accueil</a>
                <a href="services.php">Services</a>
                <a href="actualites.php">Actualités</a>
                <a href="a-propos.php">A Propos</a>
                <a href="contacts.php">Contacts</a>
            </div>
        </div>
        <div>
            <?php if (isset($_SESSION["id"])): ?>
                <?php if (basename($_SERVER["PHP_SELF"]) === "espace.php"): ?>
                    <a class="button-connexion" href="deconnexion.php">DECONNEXION</a>
                <?php elseif (basename($_SERVER["PHP_SELF"]) === "utilisateurs.php"): ?>
                    <a class="button-connexion" href="deconnexion.php">DECONNEXION</a>
                <?php elseif (basename($_SERVER["PHP_SELF"]) === "ajouter.php"): ?>
                    <a class="button-connexion" href="deconnexion.php">DECONNEXION</a>
                <?php elseif (basename($_SERVER["PHP_SELF"]) === "gerer-actualites.php"): ?>
                    <a class="button-connexion" href="deconnexion.php">DECONNEXION</a>
                <?php else: ?>
                    <a class="button-connexion" href="espace.php">MON ESPACE</a>
                <?php endif; ?>
            <?php elseif (isset($_SESSION["client_id"])): ?>
                <?php if (basename($_SERVER["PHP_SELF"]) === "espace-client.php"): ?>
                    <a class="button-connexion" href="deconnexion.php">DECONNEXION</a>
                <?php else: ?>
                    <a class="button-connexion" href="espace-client.php">MON ESPACE</a>
                <?php endif; ?>
            <?php else: ?>
                <a class="button-connexion" href="login.php">CONNEXION</a>
            <?php endif; ?>
        </div>
    </nav>
</section>