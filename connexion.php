<?php 
    include "entete.php";
    $message = "";
    
    // verifie qu'on a envoyé les données
    if(isset($_POST['login']) && isset($_POST['password'])){
        // On cherche dans la bd une correspondance
        $query = $pdo->prepare('SELECT * FROM utilisateurs WHERE login = :login');
        $query->execute([
            'login' => $_POST['login']
        ]);
        
        // On récupère l'utilisateur
        $utilisateur = $query->fetch(PDO::FETCH_ASSOC);
        
        if(!$utilisateur){
            $message = "Login incorrect !!";
        } else {
            // VÉRIFICATION AVEC PASSWORD_VERIFY() au lieu de comparaison directe
            if (password_verify($_POST['password'], $utilisateur['mot_de_passe'])) {
                // Mot de passe correct
                $_SESSION['user_id'] = $utilisateur['id'];
                $_SESSION['user_name'] = $utilisateur['nom'];
                $_SESSION['user_role'] = $utilisateur['role'];

                // on peut aller sur accueil
                header('Location: ./accueil.php');
                exit;
            } else {
                $message = "Mot de passe incorrect !!";
            }
        }
    }
?>
<div class="container">
    <form action="" method="post">
        <h2>Connexion</h2>
        <input type="text" name="login" placeholder="Entrez login" required>
        <input type="password" name="password" placeholder="Entrez votre mot de passe" required>
        <button type="submit">Connexion</button>
        <?php if($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
    </form>
</div>