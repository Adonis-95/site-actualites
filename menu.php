<?php 
    $user_role = $_SESSION['user_role'] ?? '';
    $user_id = $_SESSION['user_id'] ?? null;
?>

<nav>
    <div class="container">
        <a href="<?php echo URL_RACINE; ?>accueil.php">Accueil</a>
        <?php if($user_role == 'editeur' || $user_role == 'administrateur'): ?>
            <a href="<?php echo URL_RACINE; ?>categories/liste.php">Catégories</a>
        <?php endif; ?>
        
        <?php if($user_role == 'administrateur'): ?>
            <a href="<?php echo URL_RACINE; ?>utilisateurs/liste.php">Utilisateurs</a>
        <?php endif; ?>
        
        <?php if(isset($user_id)): ?>
            <a href="<?php echo URL_RACINE; ?>deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="<?php echo URL_RACINE; ?>connexion.php">Connexion</a>
        <?php endif; ?>
    </div>
</nav>