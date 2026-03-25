<?php 
    include "../entete.php";
    
    // verifier que l'utilisateur est connecte et qu'il est admin
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../connexion.php');
        exit;
    }
    if ($_SESSION['user_role'] != 'administrateur') {
        header('Location: ../accueil.php');
        exit;
    }
    
    $message = "";
    
    // traiter le formulaire
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nom = $_POST['nom'] ?? '';
        $prenom = $_POST['prenom'] ?? '';
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        
        // validation
        if (empty($nom) || empty($prenom) || empty($login) || empty($password) || empty($role)) {
            $message = "Tous les champs sont obligatoires !";
        } else {
            // hasher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            // inserer dans la BD
            $query = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, mot_de_passe, role) VALUES (:nom, :prenom, :login, :password, :role)");
            $query->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':login' => $login,
                ':password' => $hashedPassword,
                ':role' => $role
            ]);
            $message = "Utilisateur ajouté avec succès !";
            header('Location: liste.php');
            exit;
        }
    }
?>

<div class="container">
    <h2>Ajouter un utilisateur</h2>

    <?php if ($message) { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="text" name="prenom" placeholder="Prénom" required>
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        
        <select name="role" required>
            <option value="">-- Sélectionner un rôle --</option>
            <option value="visiteur">Visiteur</option>
            <option value="editeur">Éditeur</option>
            <option value="administrateur">Administrateur</option>
        </select>
        
        <button type="submit">Ajouter</button>
    </form>

    <a href="liste.php"><button>Retour à la liste</button></a>
</div>